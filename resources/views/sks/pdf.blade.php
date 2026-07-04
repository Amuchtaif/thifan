<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Keputusan Pelatih</title>
    <style>
        @page {
            size: A4;
            margin: 40px 50px 40px 50px;
        }
        body {
            font-family: 'Times New Roman', Times, Georgia, serif;
            font-size: 13.5px;
            line-height: 1.5;
            color: #111;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin-bottom: 5px;
        }
        .metadata-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            font-size: 13.5px;
            margin-bottom: 15px;
        }
        .metadata-table td {
            padding: 2px 0;
        }
        .recipient-block {
            font-size: 13.5px;
            line-height: 1.4;
            margin-bottom: 20px;
        }
        .bismillah-container {
            text-align: center;
            margin: 15px 0 5px 0;
        }
        .bismillah-img {
            height: 30px;
            width: auto;
        }
        .greeting {
            text-align: center;
            font-style: italic;
            font-size: 13.5px;
            margin-bottom: 10px;
        }
        .opening-text {
            text-align: justify;
            font-style: italic;
            font-size: 13.5px;
            line-height: 1.5;
            margin-bottom: 15px;
        }
        .details-table {
            width: 90%;
            margin: 15px auto;
            border-collapse: collapse;
            border: none;
            font-size: 13.5px;
        }
        .details-table td {
            padding: 4px 0;
            vertical-align: top;
        }
        .mandate-text {
            text-align: center;
            font-size: 13.5px;
            line-height: 1.5;
            margin: 15px 0;
        }
        .closing-text {
            text-align: justify;
            font-style: italic;
            font-size: 13.5px;
            line-height: 1.5;
            margin-bottom: 10px;
        }
        .closing-greeting {
            text-align: center;
            font-style: italic;
            font-size: 13.5px;
            margin-bottom: 25px;
        }
        .watermark {
            position: absolute;
            top: 250px;
            left: 137px;
            width: 320px;
            height: auto;
            opacity: 0.05;
            z-index: -1000;
        }
    </style>
</head>
<body>

    <!-- Watermark Background -->
    <div class="watermark">
        <img src="{{ public_path('logo-kumfu.png') }}" style="width: 320px; height: auto;">
    </div>

    <!-- Kop Surat -->
    <table class="header-table">
        <tr>
            <!-- Left Logo Column -->
            <td style="width: 90px; vertical-align: middle; text-align: left; padding-bottom: 5px;">
                <img src="{{ public_path('logo-kumfu.png') }}" style="width: 80px; height: auto; display: block;" alt="Logo Kumfu">
            </td>
            <!-- Center Header Text Column -->
            <td style="vertical-align: middle; text-align: center; padding-bottom: 5px;">
                <div style="font-size: 20px; font-weight: bold; color: #000; margin: 0; text-transform: uppercase; letter-spacing: 0.5px;">
                    PERGURUAN PUSAT THIFAN PO KHAN
                </div>
                <div style="font-size: 16.5px; font-weight: bold; color: #000; margin: 3px 0 0 0; text-transform: uppercase; letter-spacing: 0.3px;">
                    KUMFU MUSLIM KEPALAN TANGAN BANGSAWAN
                </div>
                <div style="font-size: 11.5px; color: #000; margin: 5px 0 0 0;">
                    Jl. Kalitanjung No. 52B Kel. Karya Mulya Kec. Kesambi – Kota Cirebon 45135
                </div>
                <div style="font-size: 11.5px; color: #000; margin: 3px 0 0 0;">
                    Email: <span style="color: #0066cc; text-decoration: underline;">kmkataba@gmail.com</span> Telepon: <span style="color: #0066cc; text-decoration: underline;">08971217018</span>
                </div>
            </td>
            <!-- Right Dummy Column for Perfect Balancing -->
            <td style="width: 90px; vertical-align: middle; padding-bottom: 5px;"></td>
        </tr>
    </table>
    
    <!-- Divider Double Lines with Reset Spacings for Dompdf -->
    <div style="font-size: 0px; line-height: 0px; height: 0px; border-top: 4.5px solid #000; margin-top: 5px; padding: 0; clear: both;"></div>
    <div style="font-size: 0px; line-height: 0px; height: 0px; border-top: 1.5px solid #000; margin-top: 2.5px; margin-bottom: 20px; padding: 0; clear: both;"></div>

    @php
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $date = $sk->tanggal_terbit ? \Carbon\Carbon::parse($sk->tanggal_terbit) : \Carbon\Carbon::now();
        $formattedDate = $date->format('j') . ' ' . $months[$date->format('n')] . ' ' . $date->format('Y');
        
        $startDate = $sk->masa_berlaku_mulai ? \Carbon\Carbon::parse($sk->masa_berlaku_mulai) : null;
        $formattedStart = $startDate ? $startDate->format('j') . ' ' . $months[$startDate->format('n')] . ' ' . $startDate->format('Y') : '-';
        
        $endDate = $sk->masa_berlaku_selesai ? \Carbon\Carbon::parse($sk->masa_berlaku_selesai) : null;
        $formattedEnd = $endDate ? $endDate->format('j') . ' ' . $months[$endDate->format('n')] . ' ' . $endDate->format('Y') : '-';

        $birthDate = optional($sk->coach)->tanggal_lahir ? \Carbon\Carbon::parse($sk->coach->tanggal_lahir) : null;
        $formattedBirth = $birthDate ? $birthDate->format('j') . ' ' . $months[$birthDate->format('n')] . ' ' . $birthDate->format('Y') : '-';
    @endphp

    <!-- Date, Nomor, Perihal -->
    <table class="metadata-table">
        <tr>
            <td style="width: 60px;">Nomor</td>
            <td style="width: 10px; text-align: center;">:</td>
            <td>{{ $sk->nomor_sk }}</td>
            <td style="text-align: right;">Cirebon, {{ $formattedDate }}</td>
        </tr>
        <tr>
            <td>Perihal</td>
            <td style="text-align: center;">:</td>
            <td colspan="2">Keputusan Pengangkatan Pelatih Thifan Po Khan</td>
        </tr>
    </table>

    <!-- Recipient -->
    <div class="recipient-block">
        Kepada Yth.,<br>
        <strong>{{ optional($sk->coach)->nama_lengkap }}</strong><br>
        {{ optional($sk->coach)->alamat }}
    </div>

    <!-- Islamic Heading -->
    <div class="bismillah-container">
        <img src="{{ public_path('bismillah_calligraphy.png') }}" class="bismillah-img" alt="Bismillah">
    </div>
    <div class="greeting">Assalamualaikum warahmatullahi wabarakatuh</div>

    <!-- Opening Text -->
    <div class="opening-text">
        Segala puji bagi Allah Tuhan semesta alam, selawat serta salam semoga tercurah kepada Nabi Muhammad Shallallahu ‘alaihi wasallam beserta pengikutnya hingga hari kiamat kelak. Dengan izin Allah yang maha kuasa, Perguruan Pusat Thifan Po Khan Kumfu Muslim Kepalan Tangan Bangsawan memutuskan bahwa:
    </div>

    <!-- Grid Details -->
    <table class="details-table">
        <tr>
            <td style="width: 150px;">Nama Lengkap</td>
            <td style="width: 15px; text-align: center;">:</td>
            <td><strong>{{ optional($sk->coach)->nama_lengkap }}</strong></td>
        </tr>
        <tr>
            <td>Niath</td>
            <td style="text-align: center;">:</td>
            <td>{{ optional($sk->coach)->kode_pelatih }}</td>
        </tr>
        <tr>
            <td>NIK</td>
            <td style="text-align: center;">:</td>
            <td>{{ optional($sk->coach)->nik }}</td>
        </tr>
        <tr>
            <td>Alamat Lengkap</td>
            <td style="text-align: center;">:</td>
            <td>{{ optional($sk->coach)->alamat }}</td>
        </tr>
        <tr>
            <td>Tempat/Tanggal Lahir</td>
            <td style="text-align: center;">:</td>
            <td>{{ optional($sk->coach)->tempat_lahir }}, {{ $formattedBirth }}</td>
        </tr>
        <tr>
            <td>Tingkat</td>
            <td style="text-align: center;">:</td>
            <td>{{ optional($sk->coach)->tingkatan ?? 'Dasar 1/Fuen Namsuit (Putih)' }}</td>
        </tr>
        <tr>
            <td>Berlaku</td>
            <td style="text-align: center;">:</td>
            <td>Sejak tanggal ditetapkannya hingga {{ $formattedEnd }}</td>
        </tr>
    </table>

    <!-- Mandate Text -->
    <div class="mandate-text">
        <strong>Kami berikan amanah dan mandat sebagai Pelatih</strong> untuk mengajarkan ilmu Thifan Po Khan dengan baik dan benar sesuai dengan keilmuan Thifan Po Khan yang berlandaskan Pedoman Kitab Asas Thifan Po Khan dan sesuai dengan prosedur serta ketentuan dari Perguruan Pusat Thifan Po Khan.
    </div>

    <!-- Closing Text -->
    <div class="closing-text">
        Demikian surat ini kami memutuskan dan menyatakan dengan sebenar-benarnya dan agar dapat dimanfaatkan sebagaimana mestinya, semoga Allah senantiasa memberikan taufik dan hidayahnya. Kami mengucapkan jazakumullahu khairan wabarakallahu fiikum atas perhatian dan kerja samanya.
    </div>

    <div class="closing-greeting">Wassalamualaikum warahmatullahi wabarakatuh</div>

    <!-- Signature Section -->
    <table style="width: 100%; border-collapse: collapse; border: none; font-size: 13px; margin-top: 10px;">
        <tr>
            <td style="width: 50%; text-align: center; vertical-align: top;">
                Pimpinan Perguruan Pusat<br>
                Thifan Po Khan
                
                <div style="position: relative; height: 80px; margin: 5px 0;">
                    <!-- Signature SVG -->
                    <div style="position: absolute; left: 50%; margin-left: -65px; top: 10px; z-index: 10;">
                        <svg width="130" height="60" viewBox="0 0 150 60" xmlns="http://www.w3.org/2000/svg">
                            <path d="M 20,40 Q 40,15 60,35 T 100,20 T 130,45" fill="none" stroke="#1A237E" stroke-width="2" stroke-linecap="round" />
                            <path d="M 45,30 Q 75,5 95,50" fill="none" stroke="#1A237E" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                    </div>
                    <!-- Red Stamp Seal -->
                    <div style="position: absolute; left: 20%; top: -10px; z-index: 20; opacity: 0.85;">
                        <div style="position: relative; width: 90px; height: 90px;">
                            <!-- Outer HTML circle -->
                            <div style="position: absolute; left: 0; top: 0; width: 84px; height: 84px; border: 2.5px solid #E53935; border-radius: 50%; z-index: 2;">
                                <!-- Inner HTML circle -->
                                <div style="position: absolute; left: 5px; top: 5px; width: 72px; height: 72px; border: 1px solid #E53935; border-radius: 50%;"></div>
                            </div>
                            <!-- Top curved text simulation using styled html -->
                            <div style="position: absolute; left: 0; top: 11px; width: 90px; text-align: center; font-family: Arial, sans-serif; font-size: 5px; font-weight: bold; color: #E53935; z-index: 3; text-transform: uppercase; letter-spacing: 0.2px;">
                                DEWAN PENGURUS PUSAT
                            </div>
                            <!-- Logo Image -->
                            <img src="{{ public_path('logo-kumfu.png') }}" style="position: absolute; left: 32px; top: 29px; width: 26px; height: auto; z-index: 1;">
                            <!-- Bottom text -->
                            <div style="position: absolute; left: 0; bottom: 11px; width: 90px; text-align: center; font-family: Arial, sans-serif; font-size: 5.5px; font-weight: bold; color: #E53935; z-index: 3; text-transform: uppercase; letter-spacing: 0.5px;">
                                THIFAN PO KHAN
                            </div>
                        </div>
                    </div>
                </div>
                
                <div style="margin-top: 10px;">
                    <strong>Joni Sujono</strong><br>
                    <span style="font-size: 11px; color: #555;">Niath: 23 04 63 0006</span>
                </div>
            </td>
            <td style="width: 50%; text-align: center; vertical-align: top;">
                Sekretaris Perguruan Pusat<br>
                Thifan Po Khan
                
                <div style="position: relative; height: 80px; margin: 5px 0;">
                    <!-- Signature SVG -->
                    <div style="position: absolute; left: 50%; margin-left: -65px; top: 10px; z-index: 10;">
                        <svg width="130" height="60" viewBox="0 0 150 60" xmlns="http://www.w3.org/2000/svg">
                            <path d="M 15,35 C 35,15 50,45 70,30 S 110,10 135,25" fill="none" stroke="#1A237E" stroke-width="2" stroke-linecap="round" />
                            <path d="M 60,20 Q 90,45 110,15" fill="none" stroke="#1A237E" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                    </div>
                </div>
                
                <div style="margin-top: 10px;">
                    <strong>Muhammad Faza Albiyanza</strong><br>
                    <span style="font-size: 11px; color: #555;">Niath: 23 12 00 0012</span>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
