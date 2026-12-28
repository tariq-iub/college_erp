# Alerts

SMS and WhatsApp alerts for overdue fees, attendance shortage, and published results.

- Staff find the students, prepare the messages, check them, and send them. Nothing is sent automatically. Messages prepared more than a day ago must be prepared again, because their amounts may have changed.
- **Alert Settings** holds the provider and the wording. Both channels start in test mode, which sends nothing. Twilio handles SMS and WhatsApp. An SMS company that accepts HTTP POST forms over HTTPS can be used for SMS. The provider account belongs to the institute.
- WhatsApp sends only wording that it approved beforehand. Save the approved template's ID with the alert; its numbered placeholders follow the order in which they first appear in the wording.
- Secrets are encrypted, never shown again, and left out of the activity log. Changing `APP_KEY` makes them unreadable, so enter them again after that.
- A click sends up to 100 messages. Each message is marked before the provider is called, so that it is never sent twice. When the provider gives no clear answer, the message is marked Not Known and is not sent again. Accepted by Provider does not prove delivery.
- Numbers come from the student's contact number or emergency contact. Landlines and incomplete numbers are listed and left out.
