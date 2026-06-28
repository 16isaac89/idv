<?php

namespace Database\Seeders;

use App\Models\Region;
use App\Models\District;
use App\Models\County;
use App\Models\SubCounty;
use App\Models\Parish;
use App\Models\Village;
use Illuminate\Database\Seeder;

class UgandaHierarchySeeder extends Seeder
{
    public function run()
    {
        // Regions
        $central = Region::create(['uuid' => \Str::uuid(), 'name' => 'Central', 'code' => 'REG-C']);
        $eastern = Region::create(['uuid' => \Str::uuid(), 'name' => 'Eastern', 'code' => 'REG-E']);
        $northern = Region::create(['uuid' => \Str::uuid(), 'name' => 'Northern', 'code' => 'REG-N']);
        $western = Region::create(['uuid' => \Str::uuid(), 'name' => 'Western', 'code' => 'REG-W']);

        // Central Region Districts
        $kampala = District::create(['uuid' => \Str::uuid(), 'name' => 'Kampala', 'code' => 'DIS-01', 'region_id' => $central->id]);
        $wakiso = District::create(['uuid' => \Str::uuid(), 'name' => 'Wakiso', 'code' => 'DIS-02', 'region_id' => $central->id]);
        $mukono = District::create(['uuid' => \Str::uuid(), 'name' => 'Mukono', 'code' => 'DIS-03', 'region_id' => $central->id]);

        // Eastern Region Districts
        $jinja = District::create(['uuid' => \Str::uuid(), 'name' => 'Jinja', 'code' => 'DIS-04', 'region_id' => $eastern->id]);
        $mbale = District::create(['uuid' => \Str::uuid(), 'name' => 'Mbale', 'code' => 'DIS-05', 'region_id' => $eastern->id]);
        $tororo = District::create(['uuid' => \Str::uuid(), 'name' => 'Tororo', 'code' => 'DIS-06', 'region_id' => $eastern->id]);

        // Northern Region Districts
        $gulu = District::create(['uuid' => \Str::uuid(), 'name' => 'Gulu', 'code' => 'DIS-07', 'region_id' => $northern->id]);
        $lira = District::create(['uuid' => \Str::uuid(), 'name' => 'Lira', 'code' => 'DIS-08', 'region_id' => $northern->id]);
        $kitgum = District::create(['uuid' => \Str::uuid(), 'name' => 'Kitgum', 'code' => 'DIS-09', 'region_id' => $northern->id]);

        // Western Region Districts
        $mbarara = District::create(['uuid' => \Str::uuid(), 'name' => 'Mbarara', 'code' => 'DIS-10', 'region_id' => $western->id]);
        $kasese = District::create(['uuid' => \Str::uuid(), 'name' => 'Kasese', 'code' => 'DIS-11', 'region_id' => $western->id]);
        $hoima = District::create(['uuid' => \Str::uuid(), 'name' => 'Hoima', 'code' => 'DIS-12', 'region_id' => $western->id]);

        // Kampala Counties
        $centralDiv = County::create(['uuid' => \Str::uuid(), 'name' => 'Central Division', 'code' => 'CNT-01', 'district_id' => $kampala->id]);
        $makindye = County::create(['uuid' => \Str::uuid(), 'name' => 'Makindye Division', 'code' => 'CNT-02', 'district_id' => $kampala->id]);
        $kawempe = County::create(['uuid' => \Str::uuid(), 'name' => 'Kawempe Division', 'code' => 'CNT-03', 'district_id' => $kampala->id]);

        // Wakiso Counties
        $entebbe = County::create(['uuid' => \Str::uuid(), 'name' => 'Entebbe Municipality', 'code' => 'CNT-04', 'district_id' => $wakiso->id]);
        $nsangi = County::create(['uuid' => \Str::uuid(), 'name' => 'Nsangi', 'code' => 'CNT-05', 'district_id' => $wakiso->id]);

        // Jinja Counties
        $jinjaMuni = County::create(['uuid' => \Str::uuid(), 'name' => 'Jinja Municipality', 'code' => 'CNT-06', 'district_id' => $jinja->id]);
        $bujjiri = County::create(['uuid' => \Str::uuid(), 'name' => 'Bujiri', 'code' => 'CNT-07', 'district_id' => $jinja->id]);

        // Mbarara Counties
        $mbararaMuni = County::create(['uuid' => \Str::uuid(), 'name' => 'Mbarara Municipality', 'code' => 'CNT-08', 'district_id' => $mbarara->id]);
        $rubanda = County::create(['uuid' => \Str::uuid(), 'name' => 'Rubanda', 'code' => 'CNT-09', 'district_id' => $mbarara->id]);

        // Gulu Counties
        $guluMuni = County::create(['uuid' => \Str::uuid(), 'name' => 'Gulu Municipality', 'code' => 'CNT-10', 'district_id' => $gulu->id]);

        // Sub-Counties for Kampala Central Division
        $kisenyi = SubCounty::create(['uuid' => \Str::uuid(), 'name' => 'Kisenyi', 'code' => 'SC-01', 'county_id' => $centralDiv->id]);
        $kabalagala = SubCounty::create(['uuid' => \Str::uuid(), 'name' => 'Kabalagala', 'code' => 'SC-02', 'county_id' => $centralDiv->id]);
        $makerere = SubCounty::create(['uuid' => \Str::uuid(), 'name' => 'Makerere', 'code' => 'SC-03', 'county_id' => $kawempe->id]);

        // Sub-Counties for Jinja
        $jinjaSub = SubCounty::create(['uuid' => \Str::uuid(), 'name' => 'Jinja Central', 'code' => 'SC-04', 'county_id' => $jinjaMuni->id]);
        $bujjiriSub = SubCounty::create(['uuid' => \Str::uuid(), 'name' => 'Bujjiri Sub-County', 'code' => 'SC-05', 'county_id' => $bujjiri->id]);

        // Sub-Counties for Mbarara
        $mbararaSub = SubCounty::create(['uuid' => \Str::uuid(), 'name' => 'Mbarara Central', 'code' => 'SC-06', 'county_id' => $mbararaMuni->id]);

        // Parishes for Kisenyi
        $kisenyiParish1 = Parish::create(['uuid' => \Str::uuid(), 'name' => 'Kisenyi I', 'code' => 'P-01', 'sub_county_id' => $kisenyi->id]);
        $kisenyiParish2 = Parish::create(['uuid' => \Str::uuid(), 'name' => 'Kisenyi II', 'code' => 'P-02', 'sub_county_id' => $kisenyi->id]);

        // Parishes for Makerere
        $makerereParish = Parish::create(['uuid' => \Str::uuid(), 'name' => 'Makerere Parish', 'code' => 'P-03', 'sub_county_id' => $makerere->id]);

        // Parishes for Jinja
        $jinjaParish = Parish::create(['uuid' => \Str::uuid(), 'name' => 'Jinja Parish', 'code' => 'P-04', 'sub_county_id' => $jinjaSub->id]);

        // Parishes for Mbarara
        $mbararaParish = Parish::create(['uuid' => \Str::uuid(), 'name' => 'Mbarara Parish', 'code' => 'P-05', 'sub_county_id' => $mbararaSub->id]);

        // Villages for Kisenyi I
        Village::create(['uuid' => \Str::uuid(), 'name' => 'Kisenyi Cell A', 'code' => 'V-01', 'parish_id' => $kisenyiParish1->id]);
        Village::create(['uuid' => \Str::uuid(), 'name' => 'Kisenyi Cell B', 'code' => 'V-02', 'parish_id' => $kisenyiParish1->id]);
        Village::create(['uuid' => \Str::uuid(), 'name' => 'Kisenyi Cell C', 'code' => 'V-03', 'parish_id' => $kisenyiParish1->id]);

        // Villages for Kisenyi II
        Village::create(['uuid' => \Str::uuid(), 'name' => 'Kisenyi II Cell A', 'code' => 'V-04', 'parish_id' => $kisenyiParish2->id]);
        Village::create(['uuid' => \Str::uuid(), 'name' => 'Kisenyi II Cell B', 'code' => 'V-05', 'parish_id' => $kisenyiParish2->id]);

        // Villages for Makerere
        Village::create(['uuid' => \Str::uuid(), 'name' => 'Makerere Cell', 'code' => 'V-06', 'parish_id' => $makerereParish->id]);
        Village::create(['uuid' => \Str::uuid(), 'name' => 'Kikoni Cell', 'code' => 'V-07', 'parish_id' => $makerereParish->id]);

        // Villages for Jinja
        Village::create(['uuid' => \Str::uuid(), 'name' => 'Jinja Cell', 'code' => 'V-08', 'parish_id' => $jinjaParish->id]);

        // Villages for Mbarara
        Village::create(['uuid' => \Str::uuid(), 'name' => 'Mbarara Cell', 'code' => 'V-09', 'parish_id' => $mbararaParish->id]);
    }
}
