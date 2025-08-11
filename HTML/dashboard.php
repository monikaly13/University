<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header('Location: SignIn.htm');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../CSS/dashboard.css" />
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-fixed-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="dashboard.php">Our University</a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="active"><a href="dashboard.php">Dashboard</a></li>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <li class="dropdown">
                        <button class="btn btn-default navbar-btn dropdown-toggle" data-toggle="dropdown">
                            <span class="glyphicon glyphicon-user"></span> <?php echo htmlspecialchars($_SESSION['admin_username']); ?> <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a href="dashboard.php">View</a></li>
                            <li><a href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main layout -->
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="list-group">
                <a href="dashboard.php" class="list-group-item active">
                    <i class="glyphicon glyphicon-dashboard"></i> Dashboard
                    <span class="badge"><span class="glyphicon glyphicon-chevron-right"></span></span>
                </a>
                <a href="admin.php" class="list-group-item">
                    <i class="glyphicon glyphicon-user"></i> Students
                    <span class="badge student-count">0</span>
                </a>
                <a href="newsfeed.php" class="list-group-item">
                    <i class="glyphicon glyphicon-bullhorn"></i> News Feed
                    <span class="badge news-count">0</span>
                </a>
                <a href="events.php" class="list-group-item">
                    <i class="glyphicon glyphicon-calendar"></i> Events
                    <span class="badge events-count">0</span>
                </a>
            </div>
        </aside>

        <!-- Content -->
        <main class="main-content">
            <ol class="breadcrumb"><li>You are in:</li><li class="active">Dashboard</li></ol>

            <div class="row">
                <div class="col-md-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">Top Students</div>
                        <div class="panel-body">
                            <table class="table table-striped">
                                <thead>
                                    <tr><th>#</th><th>Name</th><th>Gender</th><th>Class</th><th>Rank</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td>1</td><td>Peepoo</td><td>Male</td><td>3</td><td>1</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">News Feed</div>
                        <div class="panel-body">
                            <table class="table table-striped">
                                <thead>
                                    <tr><th>#</th><th>Title</th><th>Description</th></tr>
                                </thead>
                                <tbody id="newsFeedBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="../JS/newsfeed.js"></script>
    <script>
    $(document).ready(function() {
        // Debug: Log when page loads
        console.log('Dashboard loaded');
        
        // Debug: Add click handlers to verify navigation works
        $('.sidebar a').on('click', function(e) {
            console.log('Navigation clicked:', $(this).attr('href'));
            // Let the default link behavior work
        });
        
        // Test if navigation links are properly bound
        $('.sidebar a').each(function() {
            console.log('Navigation link found:', $(this).attr('href'), $(this).text().trim());
        });
        
        function loadDashboardData() {
            const students = JSON.parse(localStorage.getItem('students')) || [];
            const newsItems = JSON.parse(localStorage.getItem('newsItems')) || [];
            const events = JSON.parse(localStorage.getItem('events')) || [];
            
            // Update student count
            $(".student-count").text(students.length);
            
            // Update news count
            $(".news-count").text(newsItems.length);
            
            // Update events count
            $(".events-count").text(events.length);
            
            const topStudents = students
                .filter(student => ['1', '2', '3'].includes(student.rank))
                .sort((a, b) => parseInt(a.rank) - parseInt(b.rank));
            const tbody = $(".panel-body .table tbody").first();
            tbody.empty();
            topStudents.forEach((student, index) => {
                tbody.append(`
                    <tr>
                        <td>${index + 1}</td>
                        <td>${student.fname} ${student.lname}</td>
                        <td>${student.gender}</td>
                        <td>${student.class}</td>
                        <td>${student.rank}</td>
                    </tr>
                `);
            });
        }
        loadDashboardData();
        window.addEventListener('storage', function(event) {
            if (event.key === 'lastUpdate' || event.key === 'lastNewsUpdate' || event.key === 'events') {
                loadDashboardData();
            }
        });
    });
    </script>
    <script>
    $(document).ready(function() {
        function loadNewsFeed() {
            const newsItems = JSON.parse(localStorage.getItem('newsItems')) || [];
            const newsTbody = $(".panel .table tbody").eq(1);
            newsTbody.empty();
            newsItems.forEach((item, index) => {
                newsTbody.append(`
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.title}</td>
                        <td>${item.description}</td>
                    </tr>
                `);
            });
            $(".news-count").text(newsItems.length);
        }
        loadNewsFeed();
        window.addEventListener('storage', function(event) {
            if (event.key === 'lastNewsUpdate') {
                loadNewsFeed();
            }
        });
    });
    </script>

</body>
</html>


