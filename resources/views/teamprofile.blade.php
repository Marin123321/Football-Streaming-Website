<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Team Profiles - FootBall</title>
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
                            <li><a href="/live" class="hvr-underline-from-center">LIVE</a></li>
                            <li><a href="/livescore" class="hvr-underline-from-center">LIVE SCORE</a></li>
                            <li><a href="/matches" class="hvr-underline-from-center">MATCHES</a></li>
                            <li><a href="/highlight" class="hvr-underline-from-center">HIGHLIGHT</a></li>
                            <li><a href="/subscription" class="hvr-underline-from-center">SUBSCRIPTION</a></li>
                            <li><a href="/profile" class="hvr-underline-from-center">PROFILE</a></li>
                            <li><a href="/transfer" class="hvr-underline-from-center">TRANSFER HISTORY</a></li>
                            <li><a href="/teamprofile" class="hvr-underline-from-center">TEAM PROFILE</a></li>
                            <li><a href="/logout" class="hvr-underline-from-center">LOGOUT</a></li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </section>

    <section id="team-profile">
        <div class="container">
            <div class="row">
                <div class="team_profile text-center">
                    <h2>Team Profiles</h2>

                    <!-- League Selection -->
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary btn-lg" onclick="showLeagueTeams('laliga')">La Liga</button>
                        <button type="button" class="btn btn-primary btn-lg" onclick="showLeagueTeams('epl')">EPL</button>
                        <button type="button" class="btn btn-primary btn-lg" onclick="showLeagueTeams('ucl')">UEFA Champions League</button>
                        <!-- Add more leagues as needed -->
                    </div>

                    <!-- Teams List -->
                    <div id="teams-list" style="display: none;">
                        <button type="button" class="btn btn-primary btn-lg" onclick="showTeamProfile('real-madrid')">Real Madrid</button>
                        <button type="button" class="btn btn-primary btn-lg" onclick="showTeamProfile('barcelona')">FC Barcelona</button>
                        <button type="button" class="btn btn-primary btn-lg" onclick="showTeamProfile('atletico')">Atletico Madrid</button>
                        <!-- Add more team buttons as needed -->
                    </div>

                    <!-- Team Profiles Sections -->
                    <div id="real-madrid-profile" style="display: none;">
                        <h3>Real Madrid Team Profile</h3>
                        <p><strong>Manager:</strong> Carlo Ancelotti</p>
                        <p><strong>Cup Wins:</strong> 34 La Liga Titles, 13 UEFA Champions League Titles</p>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Player</th>
                                    <th>Position</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Karim Benzema</td>
                                    <td>Forward</td>
                                </tr>
                                <tr>
                                    <td>Luka Modric</td>
                                    <td>Midfielder</td>
                                </tr>
                                <!-- Add more players as needed -->
                            </tbody>
                        </table>
                    </div>

                    <div id="barcelona-profile" style="display: none;">
                        <h3>FC Barcelona Team Profile</h3>
                        <p><strong>Manager:</strong> Xavi Hernandez</p>
                        <p><strong>Cup Wins:</strong> 26 La Liga Titles, 5 UEFA Champions League Titles</p>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Player</th>
                                    <th>Position</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Lionel Messi</td>
                                    <td>Forward</td>
                                </tr>
                                <tr>
                                    <td>Frenkie de Jong</td>
                                    <td>Midfielder</td>
                                </tr>
                                <!-- Add more players as needed -->
                            </tbody>
                        </table>
                    </div>

                    <div id="atletico-profile" style="display: none;">
                        <h3>Atletico Madrid Team Profile</h3>
                        <p><strong>Manager:</strong> Diego Simeone</p>
                        <p><strong>Cup Wins:</strong> 11 La Liga Titles, 0 UEFA Champions League Titles</p>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Player</th>
                                    <th>Position</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>João Félix</td>
                                    <td>Forward</td>
                                </tr>
                                <tr>
                                    <td>Koke</td>
                                    <td>Midfielder</td>
                                </tr>
                                <!-- Add more players as needed -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="footer" class="clearfix">
        <!-- Footer content goes here (similar to the provided UI) -->
    </section>

    <section id="footer_main" class="clearfix">
        <!-- Footer content goes here (similar to the provided UI) -->
    </section>

    <script>
        function showLeagueTeams(league) {
            // Hide all team profiles
            document.getElementById('real-madrid-profile').style.display = 'none';
            document.getElementById('barcelona-profile').style.display = 'none';
            document.getElementById('atletico-profile').style.display = 'none';

            // Show the teams list for the selected league
            document.getElementById('teams-list').style.display = 'block';
        }

        function showTeamProfile(team) {
            // Hide the teams list
            document.getElementById('teams-list').style.display = 'none';

            // Show the selected team profile
            document.getElementById(team + '-profile').style.display = 'block';
        }
    </script>
</body>

</html>
