<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        Material::query()->delete();

        $items = [
            [
                'category_slug' => 'going-will',
                'category_title' => '1. Be Going To vs. Will',
                'slide_ref' => 'Slide 2',
                'title' => 'Persamaan (Similarities)',
                'subtitle' => 'Konsep dasar penggunaan masa depan',
                'formula' => null,
                'content' => [
                    'points' => [
                        'Keduanya merujuk ke masa depan (future) — membahas sesuatu yang belum terjadi.',
                        'Keduanya berarti "akan" ("will" atau "is going to happen") dalam percakapan sehari-hari.',
                    ],
                ],
                'sort_order' => 1,
            ],
            [
                'category_slug' => 'going-will',
                'category_title' => '1. Be Going To vs. Will',
                'slide_ref' => 'Slide 3–4',
                'title' => 'Be Going To — A Plan (Rencana)',
                'subtitle' => 'Sesuatu yang sudah dipikirkan sebelum berbicara',
                'formula' => 'S + Be + going to + V1 + O/C',
                'content' => [
                    'examples' => [
                        '(+) She is going to buy a new car.',
                        '(−) She is not going to buy a new car.',
                        '(?) Is she going to buy a new car?',
                    ],
                    'extra' => 'Contoh lain: I am going to go to Paris tomorrow. • She is going to start a new job on Monday.',
                ],
                'sort_order' => 2,
            ],
            [
                'category_slug' => 'going-will',
                'category_title' => '1. Be Going To vs. Will',
                'slide_ref' => 'Slide 3 & 5',
                'title' => 'Will — Pola Umum',
                'subtitle' => 'Tidak berubah bentuk untuk subjek apa pun',
                'formula' => 'S + will + V1 + O/C',
                'content' => [
                    'examples' => [
                        '(+) You will help me.',
                        '(−) You will not (won\'t) help me.',
                        '(?) Will you help me?',
                    ],
                    'extra' => 'Catatan: "will" tetap sama untuk I, You, We, They, He, She, It.',
                ],
                'sort_order' => 3,
            ],
            [
                'category_slug' => 'will-functions',
                'category_title' => '2. 5 Fungsi Will',
                'slide_ref' => 'Slide 6–11',
                'title' => 'Lima Fungsi Utama Will',
                'subtitle' => 'Spontaneous Decision, Promise, Offer, Prediction, Threat',
                'formula' => 'S + Will + V1 + O/C',
                'content' => [
                    'functions' => [
                        ['name' => '1. Spontaneous Decision (Slide 7)', 'desc' => 'Keputusan di tempat tanpa rencana.', 'ex' => 'He will answer the phone. / He will not answer the phone. / Will he answer the phone?'],
                        ['name' => '2. Promise (Slide 8)', 'desc' => 'Menyatakan janji.', 'ex' => 'She will keep her promise. / She will not keep her promise. / Will she keep her promise?'],
                        ['name' => '3. Offer (Slide 9)', 'desc' => 'Menawarkan bantuan sukarela.', 'ex' => 'He will carry your bag. / He will not carry your bag. / Will he carry your bag?'],
                        ['name' => '4. Prediction (Slide 10)', 'desc' => 'Prediksi berdasarkan opini pribadi.', 'ex' => 'It will rain tomorrow. / It will not rain tomorrow. / Will it rain tomorrow?'],
                        ['name' => '5. Threat (Slide 11)', 'desc' => 'Peringatan konsekuensi/ancaman.', 'ex' => 'You will regret this. / You will not regret this. / Will you regret this?'],
                    ],
                ],
                'sort_order' => 4,
            ],
            [
                'category_slug' => 'exercises',
                'category_title' => '3. Analisis Gambar',
                'slide_ref' => 'Slide 12–13',
                'title' => 'Exercise: Make A Sentence',
                'subtitle' => 'Analisis situasi gambar dari PPT',
                'formula' => null,
                'content' => [
                    'cases' => [
                        ['title' => 'Rapat Kantor (Slide 12)', 'type' => 'Will (Threat / Spontaneous Decision)', 'ex' => 'You will finish this report before leaving!'],
                        ['title' => 'Halte TransJakarta (Slide 13)', 'type' => 'Be Going To (A Plan / Bukti Nyata)', 'ex' => 'They are going to get on the bus.'],
                    ],
                ],
                'sort_order' => 5,
            ],
            [
                'category_slug' => 'to-be',
                'category_title' => '4. 8 Bentuk To Be',
                'slide_ref' => 'Slide 14–25',
                'title' => 'Pengertian & 8 Bentuk To Be',
                'subtitle' => 'Menyatakan keadaan, identitas, karakteristik, atau kondisi',
                'formula' => 'Am • Is • Are • Was • Were • Being • Been • Be',
                'content' => [
                    'rows' => [
                        ['form' => 'Am', 'tense' => 'Present', 'usage' => 'Subjek "I"', 'ex' => 'I am tired / I am not tired / Am I tired?'],
                        ['form' => 'Is', 'tense' => 'Present', 'usage' => 'Tunggal (He/She/It)', 'ex' => 'She is a doctor / isn\'t / Is she a doctor?'],
                        ['form' => 'Are', 'tense' => 'Present', 'usage' => 'Jamak (You/We/They)', 'ex' => 'We are at home / aren\'t / Are we at home?'],
                        ['form' => 'Was', 'tense' => 'Past', 'usage' => 'Tunggal (I/He/She/It)', 'ex' => 'He was tired / wasn\'t / Was he tired?'],
                        ['form' => 'Were', 'tense' => 'Past', 'usage' => 'Jamak (You/We/They)', 'ex' => 'They were happy / weren\'t / Were they happy?'],
                        ['form' => 'Being', 'tense' => 'Continuous', 'usage' => 'Pasif (+V3) & Sifat Sementara', 'ex' => 'The house is being built. • She is being rude today.'],
                        ['form' => 'Been', 'tense' => 'Perfect', 'usage' => 'Have/Has/Had + Been', 'ex' => 'I have been to Bali / haven\'t / Have you been to Bali?'],
                        ['form' => 'Be', 'tense' => 'Dasar', 'usage' => 'Setelah Modal Verb / "To"', 'ex' => 'You must be careful. • She wants to be a doctor.'],
                    ],
                ],
                'sort_order' => 6,
            ],
        ];

        foreach ($items as $item) {
            Material::create($item);
        }
    }
}
