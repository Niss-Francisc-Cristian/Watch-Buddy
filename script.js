$(document).ready(function() {
    function fetchUserData() {
        $.ajax({
            url: "ajax.php", 
            method: "GET",
            success: function(response) {
                
                $("#username").text(response.username);
          
                updateFavoriteItems("#favoriteMovies", response.favorite_movies);
            },
            error: function(xhr, status, error) {
                console.error("Error fetching user data:", error);
            }
        });
    }

    function updateFavoriteItems(container, items) {
        $(container).empty(); 

        items.forEach(function(item) {
            $(container).append('<div class="favorite-item"><p>' + item + '</p></div>');
        });
    }

    fetchUserData();
});
