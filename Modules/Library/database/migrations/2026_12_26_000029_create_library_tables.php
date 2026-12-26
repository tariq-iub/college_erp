<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration
{
    private const MENUS = ['library', 'library-loans', 'library-books', 'library-rules', 'student-portal-library'];

    public function up(): void
    {
        Schema::create('library_books', function (Blueprint $table) {
            $table->id();
            $table->string('title')->index();
            $table->string('author')->nullable();
            $table->string('isbn', 20)->nullable()->index();
            $table->string('category', 100)->nullable();
            $table->string('publisher')->nullable();
            $table->string('edition', 50)->nullable();
            $table->string('shelf', 50)->nullable();
            $table->timestamps();
        });

        Schema::create('library_copies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('library_books')->restrictOnDelete();
            $table->string('accession_no', 50)->unique();
            $table->unsignedBigInteger('price')->nullable();
            $table->string('status', 10)->default('available')->index();
            $table->timestamps();
        });

        Schema::create('library_rules', function (Blueprint $table) {
            $table->id();
            $table->string('borrower_type', 10)->unique();
            $table->unsignedSmallInteger('loan_days');
            $table->unsignedSmallInteger('max_books');
            $table->unsignedSmallInteger('max_renewals');
            $table->unsignedInteger('fine_per_day')->default(0);
            $table->timestamps();
        });

        // Borrowers and ledger postings belong to other modules, so their IDs carry no foreign key here.
        Schema::create('library_loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('copy_id')->constrained('library_copies')->restrictOnDelete();
            $table->string('borrower_type', 10);
            $table->unsignedBigInteger('borrower_id');
            $table->date('issued_on');
            $table->date('due_on')->index();
            $table->unsignedSmallInteger('renewals')->default(0);
            $table->unsignedInteger('fine_per_day')->default(0);
            $table->date('closed_on')->nullable()->index();
            $table->string('outcome', 10)->nullable();
            $table->unsignedBigInteger('charge')->default(0);
            $table->string('note')->nullable();
            $table->unsignedBigInteger('ledger_posting_id')->nullable();
            $table->timestamp('charge_reversed_at')->nullable();
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['borrower_type', 'borrower_id']);
        });

        foreach (['student' => [14, 2, 1, 10], 'employee' => [30, 5, 2, 0]] as $type => [$days, $books, $renewals, $fine]) {
            DB::table('library_rules')->insert(['borrower_type' => $type, 'loan_days' => $days, 'max_books' => $books, 'max_renewals' => $renewals, 'fine_per_day' => $fine, 'created_at' => now(), 'updated_at' => now()]);
        }

        $library = $this->menu('library', 'Library', null, 'bi-book', 27, null);
        $staff = [
            $library,
            $this->menu('library-loans', 'Issue and Return', 'library.loans', 'bi-arrow-left-right', 10, $library),
            $this->menu('library-books', 'Book Catalog', 'library.books', 'bi-journals', 20, $library),
            $this->menu('library-rules', 'Library Rules', 'library.rules', 'bi-sliders', 30, $library),
        ];
        $apps = Menu::withTrashed()->firstOrCreate(['slug' => 'student-portal-apps'], ['name' => 'My Apps', 'icon' => 'bi-grid', 'sort_order' => 20, 'is_active' => true, 'is_visible' => true]);
        $portal = $this->menu('student-portal-library', 'Library', 'student.library', 'bi-book', 9, $apps->id);
        Role::whereIn('slug', array_values(array_unique([config('rbac.super_admin_slug'), 'administrator'])))->get()->each(fn (Role $role) => $role->menus()->syncWithoutDetaching($staff));
        Role::where('slug', 'student')->first()?->menus()->syncWithoutDetaching([$portal]);
        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        foreach (['library_loans', 'library_rules', 'library_copies', 'library_books'] as $table) Schema::dropIfExists($table);
        foreach (array_reverse(self::MENUS) as $slug) {
            if (! $menu = Menu::withTrashed()->where('slug', $slug)->first()) continue;
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->forceDelete();
        }
        app(RbacCacheService::class)->forgetAll();
    }

    private function menu(string $slug, string $name, ?string $route, string $icon, int $sort, ?int $parentId): int
    {
        Menu::onlyTrashed()->where('slug', $slug)->first()?->restore();

        return Menu::updateOrCreate(['slug' => $slug], [
            'parent_id' => $parentId, 'name' => $name, 'route_name' => $route ? "{$route}.index" : null, 'route_pattern' => $route ? "{$route}.*" : null,
            'route_parameters' => null, 'icon' => $icon, 'sort_order' => $sort, 'is_active' => true, 'is_visible' => true,
        ])->id;
    }
};
