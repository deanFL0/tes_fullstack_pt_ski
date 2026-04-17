<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrian</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f5f5f5;
        }

        .center-container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        .card h3 {
            margin-bottom: 20px;
            text-align: center;
        }

        #result {
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <div class="center-container">
        <div class="card">
            <h3>Booking Antrian</h3>

            <form id="formAntrian">

                <div class="form-group">
                    <label>Stand</label>
                    <select name="kd_stand" class="form-control" required>
                        <option value="" disabled selected>Pilih Stand</option>
                        <option value="FT">Foto</option>
                        <option value="LK">Lukis</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Pesan</label>
                    <input id="tanggal_pesan" type="date" name="tanggal_pesan" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    Pesan Sekarang
                </button>
            </form>

            <div id="result"></div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <script>
        const today = new Date().toISOString().split('T')[0];
        document.getElementById("tanggal_pesan").setAttribute("min", today);

        $('#formAntrian').submit(function(e) {
            e.preventDefault();

            $.ajax({
                url: 'http://localhost:8000/api/antrian',
                method: 'POST',
                data: $(this).serialize(),

                beforeSend: function() {
                    $('#result').html(
                        '<div class="alert alert-info text-center">' +
                        '⏳ Memproses pesanan...' +
                        '</div>'
                    );
                },

                success: function(res) {
                    $('#result').html(
                        '<div class="alert alert-success text-center">' +
                        '<h4><b>' + res.message + '</b></h4>' +
                        '<a href="' + res.pdf_url + '" class="btn btn-info btn-sm" target="_blank">Download Nomor Antrian</a>' +
                        '</div>'
                    );
                },

                error: function(err) {
                    $('#result').html(
                        '<div class="alert alert-danger text-center">' +
                        err.responseJSON.message +
                        '</div>'
                    );
                }
            });
        });
    </script>

</body>

</html>