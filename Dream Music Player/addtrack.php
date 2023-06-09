<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <h1>Dream Music Player</h1>
        <h2>Admin</h2>

        <h4>New Track</h4>

        <div class="form">
            <form action="registration.php" method="POST" class="" novalidate>

                <div class="col-md-4">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control is-valid" id="title" value="">
                    <div class="invalid-feedback">
                    Looks good!
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <label for="Artist" class="form-label">Artist</label>
                    <input type="text" class="form-control is-valid" id="Artist" value="">
                    <div class="valid-feedback">
                        Looks good!
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <label for="length" class="form-label">Length</label>
                    <input type="number" class="form-control is-invalid" id="length">
                    <div class="invalid-feedback">
                        Length should be greater than 0!
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <label for="year" class="form-label">Year</label>
                    <input type="number" class="form-control is-invalid" id="year">
                    <div class="invalid-feedback">
                        Year should be greater than 0!
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <label for="year" class="form-label">Genres as a comma-separated list</label>
                    <textarea class="form-control is-invalid" name="fellow-text"  rows="8" placeholder="Pop,Reggae"></textarea>
                    <div class="invalid-feedback">
                        Should not be empty!
                    </div>
                </div>
              

                <div class="controls mt-5">
                     <button type="button" class="btn btn-outline-danger mx-5">Log out</button>
                     <button type="button" class="btn btn-outline-success mx-5"  type="submit">Add new Track</button>
                </div>
            </form>
        </div>
       
    </div>
</body>
</html>