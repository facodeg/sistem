<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>DIKLAT RSUD R.Moh.Noh.Nur</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <link href="{{ asset('frontend/assets/css/sipenta-style.css') }}" rel="stylesheet" />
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
        background-repeat: no-repeat;
        background-size: 800px 452px;
        background-position: top center;
        font-size: 14px;
        color: #434343;
        background-image: linear-gradient(rgba(255, 255, 255, .045) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .045) 1px, transparent 1px);
        mask-image: linear-gradient(to bottom, rgba(0, 0, 0, .9), transparent 78%);
      ">
        <header>
            <table style="width: 100%">
                <tbody>
                    <tr style="height: 0">
                        <td>
                            <img alt="apps-logo" src="{{ asset('backend/assets/img/copyright/apps-dpukab.png') }}" width="200px" />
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
                        Pendaftaran Akun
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
                        Berikut Adalah Hasil Anda melakukan pendaftaran akun Portal Simdiklat, Untuk Aksess masuk ke sistem kami
                        <span style="font-weight: 600; color: #1f1f1f">Selanjutnya</span>.
                        Silahkan Login dengan Keterangan di bawah ini :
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
                                <td>Id User</td>
                                <td>:</td>
                                <td>{{ $data['username'] }}</td>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <td>:</td>
                                <td>{{ $data['email'] }}</td>
                            </tr>
                            <tr>
                                <td>Password</td>
                                <td>:</td>
                                <td>{{ $data['password'] }}</td>
                            </tr>
                        </table>
                    </div>
                    <p style="
                margin: 0;
                margin-top: 17px;
                font-size: 16px;
                font-weight: 500;
              ">
                        Demi keamanan data..! Mohon untuk merubah password setelah berhasil login kedalam sistem.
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
