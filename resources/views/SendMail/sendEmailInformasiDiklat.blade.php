<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>DIKLAT RSUD R.Moh.Noh.Nur</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
</head>
<body style="
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #ffffff;
      font-size: 14px;
    ">
    <div style="
        max-width: 680px;
        margin: 0 auto;
        padding: 45px 30px 60px;
        background: #f4f7ff;
        background-image: url(https://diklat.rsudleuwiliang.id/frontend/assets/img/background/banner_bg_1.png);
        background-repeat: no-repeat;
        background-size: 800px 452px;
        background-position: top center;
        font-size: 14px;
        color: #434343;
      ">
        <header>
            <table style="width: 100%">
                <tbody>
                    <tr style="height: 0">
                        <td>
                            <img alt="sisninja-logo" src="https://diklat.rsudleuwiliang.id/frontend/assets/img/copyright/logo-header.png" width="200px" />
                        </td>
                        @inject('carbon', 'Carbon\Carbon')
                        <td style="text-align: right">
                            <span style="font-size: 16px; line-height: 30px; color: #ffffff">{{ $carbon::parse($data['tanggal'])->translatedFormat('d, F Y ')}}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </header>

        <main>
            <div style="
            margin: 0;
            margin-top: 70px;
            padding: 92px 30px 115px;
            background: #ffffff;
            border-radius: 30px;
            text-align: center;
                 box-shadow: 1px 1px 10px 5px rgb(105 104 104 / 30%);
          ">
                <div style="width: 100%; max-width: 489px; margin: 0 auto">
                    <h1 style="
                margin: 0;
                font-size: 24px;
                font-weight: 500;
                color: #1f1f1f;
              ">
                        Informasi Kegiatan Diklat
                    </h1>
                    <p style="
                margin: 0;
                margin-top: 17px;
                font-size: 16px;
                font-weight: 500;
              ">
                        Yth: {{ $data['nama'] }},
                    </p>
                    <p style="
                margin: 0;
                margin-top: 17px;
                font-weight: 500;
                letter-spacing: 0.56px;
              ">
                        Berikut Kami Sampaikan Informasi Kegiatan Diklat,
                        <span style="font-weight: 600; color: #1f1f1f"><a href="https://diklat.rsudleuwiliang.id/">Selanjutnya</a></span>.
                        Untuk lebih jelas, anda dapat melakukan login ke SIMDIKLAT RSUD R.Moh.Noh.Nur.:
                    </p>
                    <div style="
                margin: 0;
                margin-top: 60px;
                font-size: 14px;
                font-weight: 600;
                color: #ba3d4f;
                text-align:left;
              ">
                        <table>
                            <tr>
                                <td>Nama</td>
                                <td>:</td>
                                <td>{{ $data['nama'] }}</td>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <td>:</td>
                                <td>{{ $data['email'] }}</td>
                            </tr>
                            <tr>
                                <td>Subject</td>
                                <td>:</td>
                                <td>{{ $data['subject'] }}</td>
                            </tr>
                            @if ($data['status']!=null)
                                <tr>
                                    <td>Status</td>
                                    <td>:</td>
                                    <td>{{ $data['status'] }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td>Informasi</td>
                                <td>:</td>
                                <td class="text-primary">{{ $data['message'] }}</td>
                            </tr>
                            <hr>
                            <tr>
                                <td>By Admin</td>
                                <td>:</td>
                                <td>{{ $data['admin'] }}</td>
                            </tr>
                        </table>
                    </div>
                    <p style="
                margin: 0;
                margin-top: 17px;
                font-size: 16px;
                font-weight: 500;
              ">
                        Demi keamanan data..! Mohon untuk merubah password secara berkala.
                    </p>

                </div>
            </div>

            <p style="
            max-width: 400px;
            margin: 0 auto;
            margin-top: 90px;
            text-align: center;
            font-weight: 500;
            color: #8c8c8c;
          ">
                Perlu Bantuan? Tanya ke
                <a href="mailto:sisninjauptdpal@gmail.com" style="color: #499fb6; text-decoration: none">diklatrsudleuwiliang@gmail.com</a>
                or visit our
                <a href="https://diklat.rsudleuwiliang.id/" target="_blank" style="color: #499fb6; text-decoration: none">Help Center</a>
            </p>
        </main>

        <footer style="
          width: 100%;
          max-width: 490px;
          margin: 20px auto 0;
          text-align: center;
          border-top: 1px solid #e6ebf1;
        ">
            <p style="
            margin: 0;
            margin-top: 40px;
            font-size: 16px;
            font-weight: 600;
            color: #434343;
          ">
                SimDiklat RSUD R.Moh.Noh.Nur
            </p>
            <p style="margin: 0; margin-top: 8px; color: #434343">
                Jl. Raya Cibeber No.I, Cibeber I, Kec. Leuwiliang, Kabupaten Bogor, Jawa Barat 16640
            </p>
            <div style="margin: 0; margin-top: 16px">

            </div>
            <p style="margin: 0; margin-top: 16px; color: #434343">
                Copyright © <script>
                    document.write(new Date().getFullYear());

                </script> SimDiklat. All rights reserved.
            </p>
        </footer>
    </div>
</body>
</html>
