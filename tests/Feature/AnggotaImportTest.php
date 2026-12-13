<?php

use App\Imports\AnggotaImport;

test('nama jemaat saat import cocok walau tanda petiknya berbeda', function () {
    $normalisasi = fn ($v) => (fn () => $this->normalisasi($v))->call(new AnggotaImport);

    $db = $normalisasi("Baji' Ma'rumpa'");
    foreach (["Baji' Ma'rumpa", 'Baji’ Ma’rumpa’', 'BAJI MARUMPA', "  baji'  ma'rumpa "] as $excel) {
        expect($normalisasi($excel))->toBe($db);
    }
});
