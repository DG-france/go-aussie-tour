<?php

use App\Models\Page;
use App\Models\TeamMember;
use Illuminate\Database\Migrations\Migration;

/**
 * The platform's starter team cards ("[PLACEHOLDER: Team member name]") are removed now that the real team from
 * goaussietours.com is imported, and the team page text is the source's. Data only; safe to run on a live site.
 */
return new class extends Migration
{
    public function up(): void
    {
        TeamMember::where('name', 'like', '[PLACEHOLDER%')->get()->each->delete();

        $page = Page::where('key', 'team')->first();
        if ($page && (str_contains((string) $page->content, '[PLACEHOLDER') || str_contains((string) $page->content, '[CONFIRM') || trim(strip_tags((string) $page->content)) === '')) {
            $page->update(['content' => '<p>Meet the passionate travel experts who bring your Australia adventure to life.</p>']);
        }
    }

    public function down(): void
    {
    }
};
