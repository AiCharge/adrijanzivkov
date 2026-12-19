<?php

it('forwards the old „fondacija“ news addresses shared on social media to their new ones', function (string $old, string $new) {
    $this->get("/news/{$old}")->assertStatus(301)->assertRedirect("/news/{$new}");
})->with([
    'Easter action' => [
        'fondacijata-adrijan-zivkov-so-veligdenska-akcija-xrana-podaroci-i-poddrska-za-semejstva-vo-potreba',
        'zdruzenieto-adrijan-zivkov-so-veligdenska-akcija-xrana-podaroci-i-poddrska-za-semejstva-vo-potreba',
    ],
    'Christmas Eve' => ['so-srce-za-badnik-fondacija-adrijan-zivkov', 'so-srce-za-badnik-zdruzenie-adrijan-zivkov'],
]);
