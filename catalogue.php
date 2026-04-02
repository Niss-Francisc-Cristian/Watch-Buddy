<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Catalogue</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #6E6362; 
            padding-top: 100px;
            margin: 0;
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background-color: #394053; 
            color: white;
            padding: 10px 20px;
            z-index: 1000;
        }

        .header img {
            width: 100px;
            height: auto;
        }

        .header h1 {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }

        .btn-transparent {
            background-color: transparent;
            border-color: transparent;
            color: white;
        }

        .btn-transparent:focus {
            outline: none;
            box-shadow: none;
        }

        .btn-transparent:hover {
            background-color: #4E4A59; 
            border-color: #4E4A59; 
        }

        .btn-confirm {
            background-color: black;
            border-color: black;
            color: white;
        }

        .btn-confirm:hover {
            background-color: black;
            border-color: black;
            color: white;
        }

        .movie-container {
            margin-top: 50px;
            text-align: center;
        }

        .movie-results {
            margin-top: 20px;
        }

        .movie-results img {
            width: 100px;
            height: auto;
            margin: 10px;
        }

        .movie-details {
            margin-top: 50px;
        }

        .movie-details img {
            width: 200px;
            height: auto;
            margin-bottom: 20px;
        }

        .movie-details p {
            text-align: left;
        }

        .error-message {
            color: red;
            margin-top: 10px;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            $(".add-to-favorites").click(function(e) {
                e.preventDefault();
                var movieId = $(this).data("movie-id");

                $.post("add_to_favorites.php", { movie_id: movieId }, function(data) {
                    if (data.success) {
                        alert("Movie added to favorites successfully!");
                    } else {
                        alert("Failed to add movie to favorites!");
                    }
                }, 'json');
            });
        });
    </script>
</head>
<body>

<?php
$apiKey = "b34d341884f8c6c30ba7a4b12e2a7514"; 

function searchMovies($query) {
    global $apiKey;
    $query = urlencode($query);
    $url = "https://api.themoviedb.org/3/search/movie?api_key=$apiKey&query=$query";
    $response = file_get_contents($url);
    return json_decode($response, true);
}

function fetchMovieDetails($movieId) {
    global $apiKey;
    $url = "https://api.themoviedb.org/3/movie/$movieId?api_key=$apiKey";
    $response = file_get_contents($url);
    return json_decode($response, true);
}

function fetchMovieCredits($movieId) {
    global $apiKey;
    $url = "https://api.themoviedb.org/3/movie/$movieId/credits?api_key=$apiKey";
    $response = file_get_contents($url);
    return json_decode($response, true);
}

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['movie_id'])) {
    $movieId = $_GET['movie_id'];
    $movieDetails = fetchMovieDetails($movieId);
    $movieCredits = fetchMovieCredits($movieId);
}

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['movie_search'])) {
    $searchQuery = $_GET['movie_search'];
    $searchResults = searchMovies($searchQuery);
}
?>
<div class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-2">
                    <img src="logo.png" alt="Logo">
                </div>
                <div class="col-6 text-center">
                    <h1>Catalogue</h1>
                </div>
                <div class="col-4 text-right">
                    <a href="home.php" class="btn btn-primary btn-transparent btn-home">Home</a>
                    <a href="profile.php" class="btn btn-secondary btn-transparent">Profile</a>
                    <a href="catalogue.php" class="btn btn-secondary btn-transparent">Catalogue</a>
                    <a href="logout.php" class="btn btn-secondary btn-transparent">Logout</a>
                </div>
            </div>
        </div>
    </div>
<div class="container movie-container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <form id="searchForm" method="GET" action="">
                <div class="form-group">
                    <input type="text" class="form-control" id="movieSearch" name="movie_search" placeholder="Search for a movie" required>
                </div>
                <button type="submit" class="btn btn-lg btn-block btn-confirm">Search</button>
            </form>
        </div>
    </div>
</div>

<?php if (isset($searchResults)): ?>
    <div class="container movie-results">
        <h2 style="color: black;">Search Results</h2>
        <div class="row justify-content-center">
            <?php foreach ($searchResults['results'] as $result): ?>
                <div class="col-md-4">
                    <a href="?movie_id=<?php echo $result['id']; ?>">
                        <img src="https://image.tmdb.org/t/p/w500/<?php echo $result['poster_path']; ?>" alt="<?php echo $result['title']; ?>">
                    </a>
                    <h4 style="color: black;"><?php echo $result['title']; ?></h4>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<?php if (isset($movieDetails)): ?>
    <div class="container movie-details">
        <div class="row">
            <div class="col-md-8">
                <div class="text-right">
                    <button class="btn btn-lg btn-block btn-confirm add-to-favorites" 
                            data-id="<?php echo $movieDetails['id']; ?>" 
                            data-title="<?php echo $movieDetails['title']; ?>" 
                            data-poster="<?php echo $movieDetails['poster_path']; ?>">
                        Add to Favorites
                    </button>
                </div>
            </div>
            <div class="col-md-4">
                <img src="https://image.tmdb.org/t/p/w500/<?php echo $movieDetails['poster_path']; ?>" alt="<?php echo $movieDetails['title']; ?>">
            </div>
            <div class="col-md-8">
                <h2 class="mb-3"><span style="color: black;"><?php echo $movieDetails['title']; ?></span></h2>
                <p><strong><span style="color: black;">Description:</span></strong> <span style="color: black;"><?php echo $movieDetails['overview']; ?></span></p>
                <h4 class="mt-4 mb-3"><span style="color: black;">Actors:</span></h4>
                <div class="row">
                    <?php $actorsCount = 0; ?>
                    <?php foreach ($movieCredits['cast'] as $castMember): ?>
                        <?php if ($actorsCount < 3): ?>
                            <div class="col-md-4">
                                <a href="actor_movies.php?actor_id=<?php echo $castMember['id']; ?>">
                                    <img src="https://image.tmdb.org/t/p/w200/<?php echo $castMember['profile_path']; ?>" alt="<?php echo $castMember['name']; ?>" class="img-fluid mb-2">
                                </a>
                                <p class="mb-0"><span style="color: black;"><?php echo $castMember['name']; ?></span> <span style="color: black;">[<?php echo $castMember['character']; ?>]</span></p>
                            </div>
                            <?php $actorsCount++; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <h4 class="mt-4 mb-3"><span style="color: black;">Director:</span></h4>
                <div class="row">
                    <?php foreach ($movieCredits['crew'] as $crewMember): ?>
                        <?php if ($crewMember['job'] === 'Director'): ?>
                            <div class="col-md-4">
                                <a href="director_movies.php?director_id=<?php echo $crewMember['id']; ?>">
                                    <img src="https://image.tmdb.org/t/p/w200/<?php echo $crewMember['profile_path']; ?>" alt="<?php echo $crewMember['name']; ?>" class="img-fluid mb-2">
                                </a>
                                <p class="mb-0"><span style="color: black;"><?php echo $crewMember['name']; ?></span></p>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
    $(document).ready(function() {
        $(".add-to-favorites").click(function(e) {
            e.preventDefault();
            var movieId = $(this).data("id");
            var movieTitle = $(this).data("title");
            var moviePoster = $(this).data("poster");

            $.post("add_to_favorites.php", { 
                movie_id: movieId, 
                movie_title: movieTitle,
                movie_poster: moviePoster
            }, function(data) {
                if (data.success) {
                    alert("Movie added to favorites successfully!");
                } else {
                    alert("Failed to add movie to favorites!");
                }
            }, 'json');
        });
    });
</script>




</body>
</html>
