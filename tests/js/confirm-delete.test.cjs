const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

function setup(confirmResult) {
    let listener;
    let dialogOptions;
    class Form {
        constructor() { this.dataset = { confirmDelete: 'Delete this university?' }; this.submissions = 0; }
        hasAttribute(name) {
            return (name === 'data-confirm-delete' && 'confirmDelete' in this.dataset)
                || (name === 'data-confirm-restore' && 'confirmRestore' in this.dataset);
        }
        requestSubmit(submitter) {
            const repeated = { target: this, submitter, preventDefault() { this.prevented = true; } };
            listener(repeated);
            if (!repeated.prevented) this.submissions++;
        }
    }
    const window = { Swal: { fire: async options => { dialogOptions = options; return { isConfirmed: confirmResult }; } } };
    const document = { addEventListener: (type, callback) => { if (type === 'submit') listener = callback; } };
    vm.runInNewContext(fs.readFileSync('public/assets/js/confirm-delete.js', 'utf8'), { window, document, HTMLFormElement: Form, WeakSet });
    return { Form, listener, window, options: () => dialogOptions };
}

test('cancel keeps the form from submitting', async () => {
    const { Form, listener, options } = setup(false);
    const form = new Form();
    const event = { target: form, preventDefault() { this.prevented = true; } };
    await listener(event);
    assert.equal(event.prevented, true);
    assert.equal(form.submissions, 0);
    assert.equal(options().text, 'Delete this university?');
});

test('confirmation submits the original form once and retains its submitter', async () => {
    const { Form, listener } = setup(true);
    const form = new Form();
    const submitter = { form };
    let submittedBy;
    const original = form.requestSubmit.bind(form);
    form.requestSubmit = button => { submittedBy = button; original(button); };
    await listener({ target: form, submitter, preventDefault() {} });
    assert.equal(form.submissions, 1);
    assert.equal(submittedBy, submitter);
});

test('a permanent-delete form uses its specific warning', async () => {
    const { Form, listener, options } = setup(false);
    const form = new Form();
    form.dataset.confirmTitle = 'Permanently Delete Session?';
    form.dataset.confirmDelete = 'This action cannot be undone.';
    form.dataset.confirmButton = 'Delete Permanently';
    await listener({ target: form, preventDefault() {} });
    assert.equal(options().title, 'Permanently Delete Session?');
    assert.equal(options().text, 'This action cannot be undone.');
    assert.equal(options().confirmButtonText, 'Delete Permanently');
});

test('a browser confirmation protects deletion if SweetAlert2 fails to load', async () => {
    const { Form, listener, window } = setup(false);
    delete window.Swal;
    window.confirm = () => false;
    const form = new Form();
    await listener({ target: form, preventDefault() {} });
    assert.equal(form.submissions, 0);
});

test('canceling restoration leaves the record unchanged', async () => {
    const { Form, listener, options } = setup(false);
    const form = new Form();
    form.dataset = { confirmRestore: 'Restore this university?' };
    await listener({ target: form, preventDefault() {} });
    assert.equal(form.submissions, 0);
    assert.equal(options().title, 'Confirm Restoration');
    assert.equal(options().text, 'Restore this university?');
    assert.equal(options().confirmButtonText, 'Restore');
});

test('confirming restoration submits the original form once', async () => {
    const { Form, listener } = setup(true);
    const form = new Form();
    form.dataset = { confirmRestore: 'Restore this session?' };
    const submitter = { form };
    let submittedBy;
    const original = form.requestSubmit.bind(form);
    form.requestSubmit = button => { submittedBy = button; original(button); };
    await listener({ target: form, submitter, preventDefault() {} });
    assert.equal(form.submissions, 1);
    assert.equal(submittedBy, submitter);
});

test('restoration still requires confirmation if SweetAlert2 fails to load', async () => {
    const { Form, listener, window } = setup(false);
    delete window.Swal;
    window.confirm = () => false;
    const form = new Form();
    form.dataset = { confirmRestore: 'Restore this record?' };
    await listener({ target: form, preventDefault() {} });
    assert.equal(form.submissions, 0);
});
