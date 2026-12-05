<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomQuestionSeeder extends Seeder
{
    public function run(): void
    {
        Question::query()->delete();
        Room::query()->delete();

        $rooms = [
            [
                'room_number' => 1,
                'badge' => 'Unit 1 • Present To Be',
                'title' => 'Am, Is, Are',
                'description' => 'To Be bentuk Present untuk subjek tunggal, jamak, dan "I".',
                'code_digits' => ['7', '2', '9', '4'],
                'questions' => [
                    [
                        'question_type' => 'choice',
                        'context' => 'Lengkapi kalimat identitas (Slide 14 & 16):',
                        'question_text' => '"I ___ a teacher."',
                        'options' => ['am', 'is', 'are', 'was'],
                        'correct_index' => 0,
                        'hint' => 'Subjek "I" pada Present Tense selalu memakai "am".',
                        'explanation' => 'Benar! Untuk subjek "I" dalam present tense, gunakan "am".',
                    ],
                    [
                        'question_type' => 'error_fix',
                        'context' => 'Temukan & perbaiki kesalahan grammar pada kalimat ini:',
                        'question_text' => '"She are a doctor at the hospital."',
                        'options' => ['Ganti "are" → "is"', 'Ganti "She" → "I"', 'Ganti "a" → "an"', 'Sudah benar'],
                        'correct_index' => 0,
                        'hint' => 'Subjek tunggal orang ketiga (He/She/It) memakai "is", bukan "are" (Slide 17).',
                        'explanation' => 'Tepat! Kalimat yang benar adalah "She is a doctor at the hospital."',
                    ],
                    [
                        'question_type' => 'arrange',
                        'context' => 'Susun kata acak berikut menjadi kalimat tanya (?) yang benar (Slide 18):',
                        'question_text' => 'Are we at home?',
                        'options' => ['home?', 'we', 'Are', 'at'],
                        'correct_index' => 0,
                        'hint' => 'Pola kalimat tanya (?): Are + S + Complement?',
                        'explanation' => 'Mantap! Susunan yang tepat adalah "Are we at home?"',
                    ],
                    [
                        'question_type' => 'choice',
                        'context' => 'Bentuk negatif untuk subjek "You" (Slide 18):',
                        'question_text' => '"You ___ tired today."',
                        'options' => ["isn't", "am not", "aren't", "wasn't"],
                        'correct_index' => 2,
                        'hint' => '"You" selalu memakai "are", bentuk negatifnya "are not (aren\'t)".',
                        'explanation' => 'Benar! "You" baik tunggal maupun jamak selalu memakai "are / aren\'t".',
                    ],
                ],
            ],
            [
                'room_number' => 2,
                'badge' => 'Unit 2 • Past To Be',
                'title' => 'Was & Were',
                'description' => 'To Be bentuk lampau (Past Tense) untuk subjek tunggal dan jamak.',
                'code_digits' => ['4', '8', '1', '6'],
                'questions' => [
                    [
                        'question_type' => 'choice',
                        'context' => 'Kalimat lampau dengan penanda waktu "two days ago" (Slide 14 & 19):',
                        'question_text' => '"He ___ sick two days ago."',
                        'options' => ['is', 'was', 'were', 'are'],
                        'correct_index' => 1,
                        'hint' => 'Past tense untuk subjek tunggal (I, He, She, It) adalah "was".',
                        'explanation' => 'Tepat! Subjek "He" pada waktu lampau memakai "was".',
                    ],
                    [
                        'question_type' => 'error_fix',
                        'context' => 'Perbaiki kesalahan To Be lampau pada kalimat berikut (Slide 20):',
                        'question_text' => '"We was very happy last week."',
                        'options' => ['Ganti "was" → "were"', 'Ganti "We" → "They"', 'Ganti "happy" → "happily"', 'Sudah benar'],
                        'correct_index' => 0,
                        'hint' => 'Subjek jamak (You, We, They) di masa lampau harus memakai "were".',
                        'explanation' => 'Benar! Kalimat yang tepat adalah "We were very happy last week."',
                    ],
                    [
                        'question_type' => 'arrange',
                        'context' => 'Susun kata berikut menjadi kalimat negatif (-) Past Tense (Slide 19):',
                        'question_text' => 'He was not tired.',
                        'options' => ['tired.', 'not', 'He', 'was'],
                        'correct_index' => 0,
                        'hint' => 'Pola (-): S + was not + Complement.',
                        'explanation' => 'Sempurna! Susunannya adalah "He was not tired."',
                    ],
                    [
                        'question_type' => 'choice',
                        'context' => 'Jawaban singkat kalimat tanya Past Tense (Slide 20):',
                        'question_text' => '"Were they at the party?" — "No, they ___."',
                        'options' => ["wasn't", "aren't", "weren't", "don't"],
                        'correct_index' => 2,
                        'hint' => 'Cek Slide 20: Jawaban singkat negatif untuk "Were they...?" adalah "No, they weren\'t."',
                        'explanation' => 'Tepat! Pertanyaan dengan "Were" dijawab dengan "weren\'t".',
                    ],
                ],
            ],
            [
                'room_number' => 3,
                'badge' => 'Unit 3 • Continuous, Perfect & Basic',
                'title' => 'Being, Been & Be',
                'description' => 'Membedakan fungsi being, been, dan bentuk dasar be.',
                'code_digits' => ['5', '3', '6', '2'],
                'questions' => [
                    [
                        'question_type' => 'choice',
                        'context' => 'Pasif Continuous — sedang dikerjakan saat ini (Slide 21):',
                        'question_text' => '"The house is ___ built right now."',
                        'options' => ['be', 'been', 'being', 'was'],
                        'correct_index' => 2,
                        'hint' => 'Rumus Pasif Continuous: S + am/is/are + being + V3.',
                        'explanation' => 'Benar! "is being built" menandakan rumah sedang dibangun sekarang.',
                    ],
                    [
                        'question_type' => 'error_fix',
                        'context' => 'Perbaiki kesalahan pada kalimat Perfect Tense ini (Slide 23):',
                        'question_text' => '"I have being to Bali twice."',
                        'options' => ['Ganti "being" → "been"', 'Ganti "have" → "is"', 'Ganti "being" → "be"', 'Sudah benar'],
                        'correct_index' => 0,
                        'hint' => 'Setelah have/has pada Perfect Tense, gunakan "been", bukan "being".',
                        'explanation' => 'Betul! Kalimat yang benar adalah "I have been to Bali twice."',
                    ],
                    [
                        'question_type' => 'arrange',
                        'context' => 'Susun kata berikut menjadi kalimat Temporary Nature (Slide 22):',
                        'question_text' => 'She is being rude today.',
                        'options' => ['today.', 'being', 'She', 'rude', 'is'],
                        'correct_index' => 0,
                        'hint' => 'Subjek + is + being + sifat + keterangan waktu.',
                        'explanation' => 'Benar! "She is being rude today." menunjukkan perilaku sementara.',
                    ],
                    [
                        'question_type' => 'choice',
                        'context' => 'Bentuk dasar setelah modal verb atau "to" (Slide 24):',
                        'question_text' => '"You must ___ careful, and she wants to ___ a doctor."',
                        'options' => ['been / been', 'be / be', 'being / be', 'is / be'],
                        'correct_index' => 1,
                        'hint' => 'Setelah modal (must, will, can, should) atau "to", gunakan bentuk dasar "be".',
                        'explanation' => 'Tepat! Keduanya wajib memakai bentuk dasar "be".',
                    ],
                ],
            ],
            [
                'room_number' => 4,
                'badge' => 'Unit 4 • Future Tenses',
                'title' => 'Be Going To vs. Will',
                'description' => 'Membedakan rencana matang (Plan) dan 5 fungsi Will.',
                'code_digits' => ['9', '0', '4', '7'],
                'questions' => [
                    [
                        'question_type' => 'choice',
                        'context' => 'Sudah direncanakan sebelum berbicara (Slide 3 & 4):',
                        'question_text' => '"She has saved money for months. She ___ buy a new car."',
                        'options' => ['will', 'is going to', 'are going to', 'was going to'],
                        'correct_index' => 1,
                        'hint' => 'Rencana (A Plan) memakai: S + Be + going to + V1.',
                        'explanation' => 'Benar! Karena sudah menabung berbulan-bulan, gunakan "is going to".',
                    ],
                    [
                        'question_type' => 'choice',
                        'context' => 'Telepon berdering tiba-tiba — Spontaneous Decision (Slide 7):',
                        'question_text' => '"The phone is ringing! He ___ answer the phone."',
                        'options' => ['is going to', 'will', 'was', 'has been'],
                        'correct_index' => 1,
                        'hint' => 'Keputusan mendadak di tempat memakai "will".',
                        'explanation' => 'Tepat! Spontaneous decision menggunakan "will".',
                    ],
                    [
                        'question_type' => 'error_fix',
                        'context' => 'Perbaiki kesalahan struktur "Will" pada kalimat berikut (Slide 5):',
                        'question_text' => '"He wills carry your heavy bag."',
                        'options' => ['Ganti "wills" → "will"', 'Ganti "carry" → "carries"', 'Ganti "He" → "They"', 'Sudah benar'],
                        'correct_index' => 0,
                        'hint' => 'Catatan Slide 5: "will" tidak pernah berubah bentuk untuk subjek apa pun (tidak pakai -s).',
                        'explanation' => 'Benar! "will" tidak ditambah -s untuk subjek He/She/It.',
                    ],
                    [
                        'question_type' => 'arrange',
                        'context' => 'Susun kata berikut menjadi kalimat Janji / Promise (Slide 8):',
                        'question_text' => 'She will keep her promise.',
                        'options' => ['promise.', 'will', 'She', 'her', 'keep'],
                        'correct_index' => 0,
                        'hint' => 'Pola: S + will + V1 + O.',
                        'explanation' => 'Tepat! "She will keep her promise." adalah contoh fungsi Promise.',
                    ],
                ],
            ],
            [
                'room_number' => 5,
                'badge' => 'Unit 5 • Tantangan Akhir',
                'title' => 'Analisis Situasi & Pola',
                'description' => 'Soal gabungan analisis gambar (Slide 12–13) dan pola kalimat.',
                'code_digits' => ['3', '5', '8', '1'],
                'questions' => [
                    [
                        'question_type' => 'choice',
                        'context' => '🚌 Kasus Halte Bus (Slide 13): Penumpang antre di depan pintu bus yang terbuka.',
                        'question_text' => 'Kalimat yang paling tepat menggambarkan situasi ini adalah:',
                        'options' => [
                            'They are going to get on the bus.',
                            'They will get on the bus spontaneously.',
                            'They are being get on the bus.',
                            'They were going to get on the bus.',
                        ],
                        'correct_index' => 0,
                        'hint' => 'Mereka sudah berbaris menunggu naik (rencana/niat jelas dengan bukti nyata).',
                        'explanation' => 'Benar! Situasi antrean di halte memakai "They are going to get on the bus."',
                    ],
                    [
                        'question_type' => 'choice',
                        'context' => '🫵 Kasus Rapat Kantor (Slide 12): Pemimpin menunjuk tegas memberi peringatan.',
                        'question_text' => 'Fungsi "Will" apa yang paling cocok untuk situasi ini?',
                        'options' => [
                            'Threat / Spontaneous Decision',
                            'A Plan (Rencana Sebelumnya)',
                            'Past Continuous Passive',
                            'Perfect Experience',
                        ],
                        'correct_index' => 0,
                        'hint' => 'Cek 5 fungsi Will di Slide 6: Spontaneous Decision, Promise, Offer, Prediction, Threat.',
                        'explanation' => 'Tepat! Peringatan mendadak saat rapat termasuk Threat atau Spontaneous Decision.',
                    ],
                    [
                        'question_type' => 'error_fix',
                        'context' => 'Perbaiki bentuk negatif "Will" pada kalimat berikut (Slide 5):',
                        'question_text' => '"You willn\'t regret this decision."',
                        'options' => ['Ganti "willn\'t" → "won\'t"', 'Ganti "regret" → "regrets"', 'Ganti "You" → "Your"', 'Sudah benar'],
                        'correct_index' => 0,
                        'hint' => 'Bentuk singkat dari "will not" adalah "won\'t", bukan "willn\'t".',
                        'explanation' => 'Betul! Bentuk singkat negatif Will adalah "won\'t".',
                    ],
                    [
                        'question_type' => 'arrange',
                        'context' => 'Susun kata berikut menjadi kalimat Prediksi (Slide 10):',
                        'question_text' => 'It will rain tomorrow.',
                        'options' => ['tomorrow.', 'It', 'rain', 'will'],
                        'correct_index' => 0,
                        'hint' => 'Pola: S + will + V1 + keterangan waktu.',
                        'explanation' => 'Sempurna! "It will rain tomorrow." adalah kalimat prediksi berbasis opini.',
                    ],
                ],
            ],
        ];

        foreach ($rooms as $roomData) {
            $questions = $roomData['questions'];
            unset($roomData['questions']);
            $room = Room::create($roomData);
            foreach ($questions as $q) {
                $room->questions()->create($q);
            }
        }
    }
}
