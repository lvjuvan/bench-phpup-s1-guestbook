<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__.'/../lib/functions.php';

class FunctionsTest extends TestCase
{
    public function testGbCleanInput()
    {
        $this->assertSame('hello', gb_clean_input('  hello  '));
    }

    public function testGbInitials()
    {
        $this->assertSame('JD', gb_initials('John Doe'));
        $this->assertSame('', gb_initials(''));
    }

    public function testGbFilterBadwords()
    {
        $text = 'This is bad and ugly';
        $bad = ['bad', 'ugly'];
        $result = gb_filter_badwords($text, $bad);
        $this->assertSame('This is *** and ****', $result);
    }

    public function testGbSortEntries()
    {
        $entries = [
            ['name' => 'b'],
            ['name' => 'a'],
        ];
        $sorted = gb_sort_entries($entries, 'name', 'asc');
        $this->assertSame('a', $sorted[0]['name']);
        $sortedDesc = gb_sort_entries($entries, 'name', 'desc');
        $this->assertSame('b', $sortedDesc[0]['name']);
    }

    public function testGbLinkHomepage()
    {
        $this->assertSame('', gb_link_homepage(''));
        $this->assertStringContainsString('http://example.com', gb_link_homepage('example.com'));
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
        $this->assertSame(5, gb_page_count(45, 10));
        $this->assertSame(1, gb_page_count(5, 10));
    }

    public function testGbTagList()
    {
        $this->assertSame('php, test', gb_tag_list(['php', 'test']));
    }

    public function testGbCountWords()
    {
        $this->assertSame(3, gb_count_words('one two three'));
    }

    public function testGbValidateEntry()
    {
        $post = ['name' => 'A', 'email' => 'bad', 'message' => 'hi'];
        $errors = gb_validate_entry($post, 10);
        $this->assertCount(3, $errors);
        $post = ['name' => 'Alice', 'email' => 'alice@example.com', 'message' => 'Hello world'];
        $errors = gb_validate_entry($post, 20);
        $this->assertCount(0, $errors);
    }
}
