<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../lib/functions.php';

class FunctionsTest extends TestCase
{
    public function testGbCleanInput()
    {
        $this->assertSame('hello', gb_clean_input('  hello  '));
    }

    public function testGbInitials()
    {
        $this->assertSame('J', gb_initials('John'));
        $this->assertSame('JDS', gb_initials('John Doe Smith'));
    }

    public function testGbFilterBadwords()
    {
        $text = 'This is bad and ugly';
        $badwords = ['bad', 'ugly'];
        $expected = 'This is *** and ****';
        $this->assertSame($expected, gb_filter_badwords($text, $badwords));
    }

    public function testGbFormatDate()
    {
        $ts = 1609459200; // 2021-01-01 UTC
        $this->assertSame('2021-01-01', gb_format_date($ts, 'Y-m-d'));
    }

    public function testGbSortEntries()
    {
        $entries = [
            ['name' => 'b'],
            ['name' => 'a'],
            ['name' => 'c']
        ];
        $sorted = gb_sort_entries($entries, 'name', 'asc');
        $this->assertSame('a', $sorted[0]['name']);
        $this->assertSame('b', $sorted[1]['name']);
        $this->assertSame('c', $sorted[2]['name']);
    }

    public function testGbLinkHomepage()
    {
        $this->assertSame('', gb_link_homepage(''));
        $this->assertSame('<a href="http://example.com" rel="nofollow">http://example.com</a>', gb_link_homepage('example.com'));
        $this->assertSame('<a href="http://example.com" rel="nofollow">http://example.com</a>', gb_link_homepage('http://example.com'));
    }

    public function testGbExcerpt()
    {
        $short = 'short';
        $this->assertSame($short, gb_excerpt($short, 10));
        $long = str_repeat('a', 100);
        $this->assertSame(substr($long, 0, 80) . '...', gb_excerpt($long, 80));
    }

    public function testGbPageCount()
    {
        $this->assertSame(3, gb_page_count(30, 10));
        $this->assertSame(4, gb_page_count(31, 10));
    }

    public function testGbTagList()
    {
        $tags = ['php', 'test'];
        $this->assertSame('php, test', gb_tag_list($tags));
    }

    public function testGbCountWords()
    {
        $text = "one two   three\nfour";
        $this->assertSame(4, gb_count_words($text));
    }

    public function testGbValidateEntry()
    {
        $post = ['name' => 'John', 'email' => 'john@example.com', 'message' => 'Hi'];
        $this->assertEmpty(gb_validate_entry($post, 100));
        $post['email'] = 'invalid';
        $errors = gb_validate_entry($post, 100);
        $this->assertContains('That e-mail address does not look right.', $errors);
    }
}
?>