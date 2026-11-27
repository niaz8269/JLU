<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Support\CasLinks;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** First mention per page of other universities, "Study in China" and "MBBS in China" links to the CAS site. */
class CasLinksTest extends TestCase
{
    use RefreshDatabase;

    private const LINK = '<a href="https://cas.moe/" target="_blank" rel="noopener">';

    public function test_each_term_is_linked_once_and_jlu_headings_and_existing_links_are_left_alone(): void
    {
        CasLinks::reset();
        $out = CasLinks::html('<h2>MBBS in China</h2><p>MBBS in China at Zhejiang University, not <a href="/x">Fudan University</a>. '
            . 'Zhejiang University again. Jilin University. Fudan University here.</p>');
        $this->assertStringContainsString('<h2>MBBS in China</h2>', $out);
        $this->assertStringContainsString('<p>MBBS in China at ' . self::LINK . 'Zhejiang University</a>', $out);
        $this->assertStringContainsString('<a href="/x">Fudan University</a>', $out);
        $this->assertStringContainsString('Zhejiang University again. Jilin University. ' . self::LINK . 'Fudan University</a> here', $out);
        $this->assertSame(2, substr_count($out, self::LINK));
        $this->assertSame('', CasLinks::text(null));
        $this->assertSame('&lt;b&gt; x', CasLinks::text('<b> x'));
    }

    public function test_this_university_is_never_linked_away_and_every_other_listed_one_is(): void
    {
        $names = config('cas_links.universities');
        $this->assertCount(42, $names);
        $this->assertNotContains('Jilin University', $names);
        $this->assertContains('Xinjiang Medical University', $names);
    }

    public function test_blog_post_content_is_linked_without_changing_the_database_row(): void
    {
        $content = '<p>Study in China with us. Study in China is popular.</p>';
        Blog::query()->create(['title' => 'T', 'slug' => 'cas-post', 'excerpt' => 'x', 'content' => $content,
            'status' => 'published', 'published_at' => '2026-01-01 00:00:00', 'created_at' => '2026-01-01 00:00:00']);
        $html = $this->get('/blog/cas-post')->assertOk()->getContent();
        $this->assertStringContainsString('<p>' . self::LINK . 'Study in China</a> with us. Study in China is popular.</p>', $html);
        $this->assertSame($content, Blog::query()->where('slug', 'cas-post')->value('content'));
    }
}
