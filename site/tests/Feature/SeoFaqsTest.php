<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Support\SeoFaqs;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Code-side FAQs (config/seo_faqs.php) on the main pages and selected blog posts. */
class SeoFaqsTest extends TestCase
{
    use RefreshDatabase;

    public function test_main_pages_show_at_least_eight_faqs_with_faqpage_schema(): void
    {
        foreach (['/', '/mbbs', '/fees', '/admissions', '/scholarships'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertSame(1, substr_count($html, '"FAQPage"'), $url . ' has one FAQPage block');
            $this->assertGreaterThanOrEqual(8, substr_count($html, '"@type":"Question"'), $url . ' question count');
            $this->assertGreaterThanOrEqual(8, substr_count($html, '<details class="ds-faq">'), $url . ' visible FAQs');
        }
    }

    public function test_merge_keeps_existing_faqs_first_and_skips_repeated_questions(): void
    {
        $merged = SeoFaqs::merge([['Is Jilin University MOE listed for MBBS?', 'Admin answer']], 'home');
        $this->assertSame('Admin answer', $merged[0][1]);
        $questions = array_map(fn ($r) => strtolower($r[0]), $merged);
        $this->assertSame(count($questions), count(array_unique($questions)));
    }

    public function test_every_blog_post_has_at_least_five_faqs(): void
    {
        $slugs = array_keys(config('blog_seo.posts'));
        $this->assertNotEmpty($slugs);
        foreach ($slugs as $slug) {
            $faqs = config('seo_faqs.blogs.' . $slug, []);
            $this->assertGreaterThanOrEqual(5, count($faqs), $slug . ' needs at least five FAQs');
            foreach ($faqs as $row) {
                $this->assertNotSame('', trim($row[0]));
                $this->assertNotSame('', trim($row[1]));
            }
        }
    }

    public function test_listed_blog_post_gets_faqs_and_others_do_not(): void
    {
        $slug = array_key_first(config('seo_faqs.blogs'));
        if ($slug === null) {
            $this->markTestSkipped('No blog posts are given FAQs in config/seo_faqs.php yet.');
        }
        foreach ([[$slug, true], ['other-post', false]] as [$s, $expected]) {
            Blog::query()->create(['title' => 'T ' . $s, 'slug' => $s, 'excerpt' => 'x', 'content' => '<p>Body</p>',
                'status' => 'published', 'published_at' => '2026-01-01 00:00:00', 'created_at' => '2026-01-01 00:00:00']);
            $html = $this->get('/blog/' . $s)->assertOk()->getContent();
            $this->assertSame($expected, str_contains($html, '"FAQPage"'), $s);
        }
    }

    public function test_answers_avoid_outdated_wording_and_state_confirmed_facts(): void
    {
        $text = json_encode(config('seo_faqs'), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        foreach (['50%', 'Aged 17', 'not ECFMG'] as $bad) {
            $this->assertStringNotContainsStringIgnoringCase($bad, $text, $bad);
        }
        $this->assertSame(0, preg_match('~(?<!March/)spring intake|(?<!September/)fall intake~i', $text));
        foreach (['ECFMG', 'WDOMS', 'PMDC', 'Xin' . 'jiang', 'XJ' . 'MU'] as $unconfirmed) {
            $this->assertStringNotContainsString($unconfirmed, $text, $unconfirmed . ' is not a confirmed JLU fact');
        }
        $this->assertStringContainsString('Jilin University is on the Ministry of Education list', $text);

        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringNotContainsString('ECFMG', $home);
    }
}
