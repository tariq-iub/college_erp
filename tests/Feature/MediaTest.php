<?php

namespace Tests\Feature;

use App\Models\User;
use App\Traits\HasMedia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Tests\TestCase;

class MediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_is_stored_ordered_and_deleted_for_its_owner(): void
    {
        Storage::fake('media');
        $owner = MediaTestUser::query()->findOrFail(User::factory()->create()->id);
        $other = MediaTestUser::query()->findOrFail(User::factory()->create()->id);
        $first = $owner->addMedia(UploadedFile::fake()->create('first.pdf', 5));
        $second = $owner->addMedia(UploadedFile::fake()->create('second.pdf', 3));
        $foreign = $other->addMedia(UploadedFile::fake()->create('other.pdf', 1));

        $this->assertNotSame($first->file_name, $second->file_name);
        $this->assertSame(5120, (int) $first->size);
        Storage::disk('media')->assertExists($first->file_name);
        $this->assertSame(Storage::disk('media')->url($first->file_name), $first->url);
        $this->assertTrue($first->model->is($owner));
        $owner->reorderMedia([$second->id, $first->id]);
        $this->assertSame(0, (int) $second->fresh()->order_column);
        $this->assertSame(1, (int) $first->fresh()->order_column);

        try {
            $owner->reorderMedia([$first->id, $foreign->id]);
            $this->fail('Media from another owner must be rejected.');
        } catch (InvalidArgumentException) {
            $this->assertSame(1, (int) $first->fresh()->order_column);
        }

        $owner->deleteMedia($first->id);
        Storage::disk('media')->assertMissing($first->file_name);
        $this->assertDatabaseMissing('media', ['id' => $first->id]);
        Storage::disk('media')->assertExists($foreign->file_name);
    }
}

class MediaTestUser extends User
{
    use HasMedia;

    protected $table = 'users';
}
