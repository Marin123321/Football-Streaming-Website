<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Matches - FootBall</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/global.css" rel="stylesheet">
    <link href="css/index.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css" />
    <link href="https://fonts.googleapis.com/css?family=Philosopher" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet" type="text/css" media="all">
    <script src="js/jquery-2.1.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</head>

<body>
    <section id="header_main" class="clearfix">
        <!-- Header content goes here (similar to the provided UI) -->
    </section>

    <section id="header" class="cd-secondary-nav">
        <div class="container">
            <div class="row">
                <nav class="navbar navbar-default">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle" data-toggle="collapse"
                            data-target="#dropdown-thumbnail-preview">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <a class="navbar-brand" href="index.html"><span class="well_2">FOOT</span>BALL <span
                                class="well_1"><i class="fa fa-dribbble"></i></span></a>
                    </div>
                    <div class="collapse navbar-collapse" id="dropdown-thumbnail-preview">
                    <ul class="nav navbar-nav">
                            <li><a href="/home" class="hvr-underline-from-center">HOME</a></li>
                            <li ><a href="/live" class="hvr-underline-from-center">LIVE</a></li>
                            <li><a href="/livescore" class="hvr-underline-from-center">LIVE SCORE</a></li>
                            <li class="active"><a href="/matches" class="hvr-underline-from-center">MATCHES</a></li>
                            <li><a href="/highlight" class="hvr-underline-from-center">HIGHLIGHT</a></li>
                            <li><a href="/subscription" class="hvr-underline-from-center">SUBSCRIPTION</a></li>
                            <li><a href="/profile" class="hvr-underline-from-center">PROFILE</a></li>
                            <li><a href="/logout" class="hvr-underline-from-center">LOGOUT</a></li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </section>

    <section id="matches">
    <div class="container">
        <div class="row">
            <div class="matches_table">
                <h2>Upcoming Matches</h2>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Teams</th>
                            <th>Location</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $match)
                            <tr>
                                <td>{{ $match->date }}</td>
                                <td>{{ $match->team }}</td>
                                <td>{{ $match->location }}</td>
                                <td>{{ $match->time }} pm</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
<!-- Additional Buttons -->
<div class="additional-buttons text-center">
    <a href="/pointstable" class="btn btn-primary btn-lg" role="button">Points Table</a>
    <a href="/transferhistory" class="btn btn-primary btn-lg" role="button">Transfer History</a>
    <a href="/teamprofile" class="btn btn-primary btn-lg" role="button">Team Profile</a>
    <a href="/teamstatics" class="btn btn-primary btn-lg" role="button">Team Statistics</a>
</div>

            </div>
        
            
        </div>
    </div>
</section>


    <section id="live">
        <div class="container">
            <div class="row">
                <div class="live_scores text-center"> <!-- Updated to center the live scores -->
                <h2>.............</h2>    
                <h2>Live Matches</h2>

                    <!-- Leagues Buttons -->
<div class="btn-group">
    <button type="button" class="btn btn-primary" onclick="showLeague('laliga')">La Liga</button>
    <button type="button" class="btn btn-primary" onclick="showLeague('epl')">EPL</button>
    <button type="button" class="btn btn-primary" onclick="showLeague('ucl')">UEFA Champions League</button>
</div>

<!-- Scores Sections -->
<div id="laliga" style="display: none;">
    <div class="score">
        <h2>La Liga Scores</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Match</th>
                    <th>Score</th>
                    <th>Time</th>
                    <th>Goal Scorers</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Barcelona vs. Real Madrid</td>
                    <td>2 - 0</td>
                    <td>90'+2</td>
                    <td>L. Messi (15'), A. Griezmann (78')</td>
                </tr>
                <tr>
                    <td>Real Betis vs. Atletico Madrid</td>
                    <td>1 - 1</td>
                    <td>45'</td>
                    <td>N. Fekir (30'), A. Correa (55')</td>
                </tr>
                <!-- Add more scores as needed -->
            </tbody>
        </table>
    </div>
</div>

<div id="epl" style="display: none;">
    <div class="score">
        <h2>EPL Scores</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Match</th>
                    <th>Score</th>
                    <th>Time</th>
                    <th>Goal Scorers</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Manchester United vs. Liverpool</td>
                    <td>1 - 1</td>
                    <td>60'</td>
                    <td>B. Fernandes (25'), M. Salah (45'+2)</td>
                </tr>
                <tr>
                    <td>Chelsea vs. Manchester City</td>
                    <td>3 - 2</td>
                    <td>75'</td>
                    <td>R. Sterling (18', 72'), N. Kante (22'), K. De Bruyne (43'), T. Werner (56')</td>
                </tr>
                <!-- Add more scores as needed -->
            </tbody>
        </table>
    </div>
</div>

<div id="ucl" style="display: none;">
    <div class="score">
        <h2>UEFA Champions League Scores</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Match</th>
                    <th>Score</th>
                    <th>Time</th>
                    <th>Goal Scorers</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Paris Saint-Germain vs. Bayern Munich</td>
                    <td>3 - 2</td>
                    <td>85'</td>
                    <td>K. Mbappe (10', 68', 80'), R. Lewandowski (18', 48')</td>
                </tr>
                <tr>
                    <td>Real Madrid vs. Juventus</td>
                    <td>2 - 1</td>
                    <td>60'</td>
                    <td>C. Ronaldo (15'), M. Asensio (30'), P. Dybala (50')</td>
                </tr>
                <!-- Add more scores as needed -->
            </tbody>
        </table>
    </div>
</div>


    <section id="footer" class="clearfix">
        <!-- Footer content goes here (similar to the provided UI) -->
    </section>

    <section id="footer_main" class="clearfix">
        <!-- Footer content goes here (similar to the provided UI) -->
    </section>

    <script>
        function showLeague(league) {
            // Hide all leagues
            document.getElementById('laliga').style.display = 'none';
            document.getElementById('epl').style.display = 'none';
            document.getElementById('ucl').style.display = 'none';

            // Show the selected league
            document.getElementById(league).style.display = 'block';
        }
    </script>
</body>

</html>
