<div class="card p-5" style="font-family: 'Times New Roman', Times, Georgia, serif; color: #111; max-width: 800px; margin: 0 auto; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border-radius: 12px; background-color: #fff; position: relative; overflow: hidden; line-height: 1.5; font-size: 13.5px; border: 1px solid #e2e8f0;">
    
    <!-- Watermark Background -->
    <div style="position: absolute; top: 50%; left: 50%; width: 320px; height: auto; margin-left: -160px; margin-top: -200px; opacity: 0.05; z-index: 1; pointer-events: none;">
        <img src="{{ asset('logo-kumfu.png') }}" style="width: 100%; height: auto;" alt="Watermark">
    </div>

    <div style="position: relative; z-index: 2;">
        <!-- Kop Surat -->
        <table style="width: 100%; border-collapse: collapse; border: none; margin-bottom: 5px;">
            <tr>
                <!-- Left Logo Column -->
                <td style="width: 90px; vertical-align: middle; text-align: left; padding-bottom: 5px;">
                    <img src="{{ asset('logo-kumfu.png') }}" style="width: 80px; height: auto; display: block;" alt="Logo Kumfu">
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
                <!-- Right Logo Column -->
                <td style="width: 90px; vertical-align: middle; text-align: right; padding-bottom: 5px;">
                    <img src="{{ asset('logo-thifan.png') }}" style="width: 80px; height: auto; display: block; margin-left: auto;" alt="Logo Thifan">
                </td>
            </tr>
        </table>
        
        <!-- Divider Double Lines -->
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
        <table style="width: 100%; border-collapse: collapse; border: none; font-size: 13.5px; margin-bottom: 15px;">
            <tr>
                <td style="width: 60px; padding: 2px 0;">Nomor</td>
                <td style="width: 10px; text-align: center; padding: 2px 0;">:</td>
                <td style="padding: 2px 0;">{{ $sk->nomor_sk }}</td>
                <td style="text-align: right; padding: 2px 0;">Cirebon, {{ $formattedDate }}</td>
            </tr>
            <tr>
                <td style="padding: 2px 0;">Perihal</td>
                <td style="text-align: center; padding: 2px 0;">:</td>
                <td colspan="2" style="padding: 2px 0;">Keputusan Pengangkatan Pelatih Thifan Po Khan</td>
            </tr>
        </table>

        <!-- Recipient -->
        <div style="font-size: 13.5px; line-height: 1.4; margin-bottom: 20px;">
            Kepada Yth.,<br>
            <strong>{{ optional($sk->coach)->nama_lengkap }}</strong><br>
            {{ optional($sk->coach)->alamat }}
        </div>

        <!-- Islamic Heading -->
        <div style="text-align: center; margin: 15px 0 5px 0;">
            <img src="{{ asset('bismillah_calligraphy.png') }}" style="height: 30px; width: auto;" alt="Bismillah">
        </div>
        <div style="text-align: center; font-style: italic; font-size: 13.5px; margin-bottom: 10px;">
            Assalamualaikum warahmatullahi wabarakatuh
        </div>

        <!-- Opening Text -->
        <div style="text-align: justify; font-style: italic; font-size: 13.5px; line-height: 1.5; margin-bottom: 15px;">
            Segala puji bagi Allah Tuhan semesta alam, selawat serta salam semoga tercurah kepada Nabi Muhammad Shallallahu ‘alaihi wasallam beserta pengikutnya hingga hari kiamat kelak. Dengan izin Allah yang maha kuasa, Perguruan Pusat Thifan Po Khan Kumfu Muslim Kepalan Tangan Bangsawan memutuskan bahwa:
        </div>

        <!-- Grid Details -->
        <table style="width: 90%; margin: 15px auto; border-collapse: collapse; border: none; font-size: 13.5px;">
            <tr>
                <td style="width: 150px; padding: 4px 0; vertical-align: top;">Nama Lengkap</td>
                <td style="width: 15px; text-align: center; padding: 4px 0; vertical-align: top;">:</td>
                <td style="padding: 4px 0; vertical-align: top;"><strong>{{ optional($sk->coach)->nama_lengkap }}</strong></td>
            </tr>
            <tr>
                <td style="padding: 4px 0; vertical-align: top;">Niath</td>
                <td style="text-align: center; padding: 4px 0; vertical-align: top;">:</td>
                <td style="padding: 4px 0; vertical-align: top;">{{ optional($sk->coach)->kode_pelatih }}</td>
            </tr>
            <tr>
                <td style="padding: 4px 0; vertical-align: top;">Alamat Lengkap</td>
                <td style="text-align: center; padding: 4px 0; vertical-align: top;">:</td>
                <td style="padding: 4px 0; vertical-align: top;">{{ optional($sk->coach)->alamat }}</td>
            </tr>
            <tr>
                <td style="padding: 4px 0; vertical-align: top;">Tempat/Tanggal Lahir</td>
                <td style="text-align: center; padding: 4px 0; vertical-align: top;">:</td>
                <td style="padding: 4px 0; vertical-align: top;">{{ optional($sk->coach)->tempat_lahir }}, {{ $formattedBirth }}</td>
            </tr>
            <tr>
                <td style="padding: 4px 0; vertical-align: top;">Tingkat</td>
                <td style="text-align: center; padding: 4px 0; vertical-align: top;">:</td>
                <td style="padding: 4px 0; vertical-align: top;">{{ optional($sk->coach)->tingkatan ?? 'Dasar 1/Fuen Namsuit (Putih)' }}</td>
            </tr>
            <tr>
                <td style="padding: 4px 0; vertical-align: top;">Tempat Melatih (Lanah)</td>
                <td style="text-align: center; padding: 4px 0; vertical-align: top;">:</td>
                <td style="padding: 4px 0; vertical-align: top;">{{ is_array($sk->daftar_lanah) ? implode(', ', $sk->daftar_lanah) : ($sk->daftar_lanah ?? '-') }}</td>
            </tr>
            <tr>
                <td style="padding: 4px 0; vertical-align: top;">Berlaku</td>
                <td style="text-align: center; padding: 4px 0; vertical-align: top;">:</td>
                <td style="padding: 4px 0; vertical-align: top;">Sejak tanggal ditetapkannya hingga {{ $formattedEnd }}</td>
            </tr>
        </table>

        <!-- Mandate Text -->
        <div style="text-align: center; font-size: 13.5px; line-height: 1.5; margin: 15px 0;">
            <strong>Kami berikan amanah dan mandat sebagai Pelatih</strong> untuk mengajarkan ilmu Thifan Po Khan dengan baik dan benar sesuai dengan keilmuan Thifan Po Khan yang berlandaskan Pedoman Kitab Asas Thifan Po Khan dan sesuai dengan prosedur serta ketentuan dari Perguruan Pusat Thifan Po Khan.
        </div>

        <!-- Closing Text -->
        <div style="text-align: justify; font-style: italic; font-size: 13.5px; line-height: 1.5; margin-bottom: 10px;">
            Demikian surat ini kami memutuskan dan menyatakan dengan sebenar-benarnya dan agar dapat dimanfaatkan sebagaimana mestinya, semoga Allah senantiasa memberikan taufik dan hidayahnya. Kami mengucapkan jazakumullahu khairan wabarakallahu fiikum atas perhatian dan kerja samanya.
        </div>

        <div style="text-align: center; font-style: italic; font-size: 13.5px; margin-bottom: 25px;">
            Wassalamualaikum warahmatullahi wabarakatuh
        </div>

        <!-- Signature Section -->
        <table style="width: 100%; border-collapse: collapse; border: none; font-size: 13px; margin-top: 10px;">
            <tr>
                <td style="width: 50%; text-align: center; vertical-align: top;">
                    Pimpinan Perguruan Pusat<br>
                    Thifan Po Khan
                    
                    <div style="position: relative; height: 80px; margin: 5px 0;">
                        <!-- Signature Image -->
                        <div style="position: absolute; left: 50%; margin-left: -35px; top: 0px; z-index: 10;">
                            <img src="{{ asset('ttd-ketua.png') }}" style="height: 70px; width: auto; max-width: 130px; display: block;" alt="TTD Pimpinan">
                        </div>
                    </div>
                    
                    <div style="margin-top: 10px;">
                        <strong>Shohibuddin</strong><br>
                        <span style="font-size: 11px; color: #555;">Niath: 22 11 63 0008</span>
                    </div>
                </td>
                <td style="width: 50%; text-align: center; vertical-align: top;">
                    Sekretaris Perguruan Pusat<br>
                    Thifan Po Khan
                    
                    <div style="position: relative; height: 80px; margin: 5px 0;">
                        <!-- Signature Image -->
                        <div style="position: absolute; left: 50%; margin-left: -35px; top: 0px; z-index: 10;">
                            <img src="{{ asset('ttd-seker.png') }}" style="height: 70px; width: auto; max-width: 130px; display: block;" alt="TTD Sekretaris">
                        </div>
                    </div>
                    
                    <div style="margin-top: 10px;">
                        <strong>Imam Abdur Rouf</strong><br>
                        <span style="font-size: 11px; color: #555;">Niath: 23 12 00 0012</span>
                    </div>
                </td>
            </tr>
        </table>
    </div>

</div>
