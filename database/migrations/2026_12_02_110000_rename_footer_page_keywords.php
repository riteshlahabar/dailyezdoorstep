<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Footer link labels: keyword => [new value, old value].
     * Updated in the database because resources/lang/{code}/lang.php
     * is regenerated from the keyword_translations table.
     */
    private function labels(): array
    {
        return [
            'page_about'             => ['About Us', 'About Page'],
            'page_privacy_policy'    => ['Privacy Policy', 'Privacy Policy Page'],
            'page_term_and_condition' => ['Terms and Conditions', 'Terms and Conditions Page'],
            'page_contact_us'        => ['Contact Us', 'Contact Us Page'],
        ];
    }

    /**
     * Run the migrations.
     */
    public function up()
    {
        foreach ($this->labels() as $keyword => [$newValue, $oldValue]) {
            $this->setValue($keyword, $oldValue, $newValue);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        foreach ($this->labels() as $keyword => [$newValue, $oldValue]) {
            $this->setValue($keyword, $newValue, $oldValue);
        }
    }

    /**
     * Rewrite a single English keyword, leaving a customised value untouched.
     */
    private function setValue(string $keyword, string $from, string $to)
    {
        DB::table('keyword_translations')
            ->where(DB::raw('BINARY `keyword`'), $keyword)
            ->where('lang_code', 'en')
            ->where('value', $from)
            ->update([
                'value'      => $to,
                'updated_at' => now(),
            ]);
    }
};
