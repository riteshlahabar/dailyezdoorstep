<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Page name used by SiteController@accountDelete to load this content.
     */
    private const PAGE_NAME = 'account-deletion';

    /**
     * Language keywords required by the page heading and the footer link.
     */
    private function keywords(): array
    {
        return [
            'en' => [
                'page_account_deletion'  => 'Account Deletion',
                'account_deletion_title' => 'Account Deletion',
            ],
            'ar' => [
                'page_account_deletion'  => 'حذف الحساب',
                'account_deletion_title' => 'حذف الحساب',
            ],
        ];
    }

    /**
     * Run the migrations.
     */
    public function up()
    {
        $this->addCmsPage();
        $this->addKeywords();
    }

    /**
     * Add the CMS content row so the page is editable from Admin > CMS.
     */
    private function addCmsPage()
    {
        $exists = DB::table('cms_contents')
            ->where('page_name', self::PAGE_NAME)
            ->exists();

        if ($exists) {
            return;
        }

        DB::table('cms_contents')->insert([
            'page_name'   => self::PAGE_NAME,
            'page_title'  => 'Account Deletion',
            'description' => 'Please update this content from Admin > CMS > Account Deletion.',
            'status'      => 1,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }

    /**
     * Add the language keywords. Written to the database because
     * resources/lang/{code}/lang.php is regenerated from this table.
     */
    private function addKeywords()
    {
        foreach ($this->keywords() as $langCode => $pairs) {
            foreach ($pairs as $keyword => $value) {
                $exists = DB::table('keyword_translations')
                    ->where(DB::raw('BINARY `keyword`'), $keyword)
                    ->where('group', 'web')
                    ->where('lang_code', $langCode)
                    ->exists();

                if ($exists) {
                    continue;
                }

                DB::table('keyword_translations')->insert([
                    'lang_code'  => $langCode,
                    'group'      => 'web',
                    'keyword'    => $keyword,
                    'value'      => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        $pageIds = DB::table('cms_contents')
            ->where('page_name', self::PAGE_NAME)
            ->pluck('id')
            ->toArray();

        if (!empty($pageIds)) {
            DB::table('cms_content_translations')
                ->whereIn('cms_id', $pageIds)
                ->delete();

            DB::table('cms_contents')
                ->whereIn('id', $pageIds)
                ->delete();
        }

        foreach ($this->keywords() as $langCode => $pairs) {
            DB::table('keyword_translations')
                ->whereIn('keyword', array_keys($pairs))
                ->where('group', 'web')
                ->where('lang_code', $langCode)
                ->delete();
        }
    }
};
