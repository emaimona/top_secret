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
    
       <div class="tracks">
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Tracks</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">1</th>
                        <td>Mark</td>
                    </tr>
                    <tr>
                        <th scope="row">2</th>
                        <td>Lord lor</td>
                    </tr>
             
                </tbody>
        </table>
       </div>
       <div class="controls">
            <a href="logout.php" type="button" class="btn btn-outline-danger mx-5">Log out</a>
            <button type="button" class="btn btn-outline-primary mx-5 disabled">Load More</button>
            <a href="" type="button" class="btn btn-outline-success mx-5">Add new Track</a>
       </div>
    </div>
</body>
</html>