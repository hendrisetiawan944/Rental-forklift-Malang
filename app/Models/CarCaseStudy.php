<?php

namespace App\Models;

/**
 * Alias kompatibilitas ke ForkliftCaseStudy (`forklift_case_studies`).
 * Mencegah referensi lama memanggil tabel `car_case_studies`.
 */
class CarCaseStudy extends ForkliftCaseStudy
{
    protected $table = 'forklift_case_studies';
}
