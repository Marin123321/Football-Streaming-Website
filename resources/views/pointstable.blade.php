<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Points Table - FootBall</title>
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
                            <li><a href="/logout" class="hvr-underline-from-center">LOGOUT</a></li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </section>

    <section id="points-table">
        <div class="container">
            <div class="row">
                <div class="points_table text-center">
                    <h2>Points Table</h2>

                    <!-- Leagues Buttons -->
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary btn-lg" onclick="showPointsTable('laliga')">La
                            Liga</button>
                        <button type="button" class="btn btn-primary btn-lg" onclick="showPointsTable('epl')">EPL</button>
                        <button type="button" class="btn btn-primary btn-lg" onclick="showPointsTable('ucl')">UEFA
                            Champions League</button>
                            
                    </div>

                    <!-- Points Table Sections -->
                    <div id="laliga-table" style="display: none;">
                        <h3>La Liga Points Table</h3>
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Team</th>
                                    <th>Played</th>
                                    <th>Won</th>
                                    <th>Drawn</th>
                                    <th>Lost</th>
                                    <th>Goals For</th>
                                    <th>Goals Against</th>
                                    <th>Points</th>
                                </tr>
                            </thead>
                            <tbody>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Real Madrid</td>
                                    <td>10</td>
                                    <td>7</td>
                                    <td>2</td>
                                    <td>1</td>
                                    <td>20</td>
                                    <td>8</td>
                                    <td>23</td>
                                </tr>
                                <tr>
                                    <td>Barcelona</td>
                                    <td>10</td>
                                    <td>6</td>
                                    <td>3</td>
                                    <td>1</td>
                                    <td>18</td>
                                    <td>9</td>
                                    <td>21</td>
                                </tr>
                                <tr>
                                    <td>Atletico Madrid</td>
                                    <td>9</td>
                                    <td>5</td>
                                    <td>3</td>
                                    <td>1</td>
                                    <td>15</td>
                                    <td>6</td>
                                    <td>18</td>
                                </tr>
                                <tr>
                                    <td>Sevilla</td>
                                    <td>10</td>
                                    <td>5</td>
                                    <td>2</td>
                                    <td>3</td>
                                    <td>14</td>
                                    <td>10</td>
                                    <td>17</td>
                                </tr>
                                <tr>
                                    <td>Real Sociedad</td>
                                    <td>9</td>
                                    <td>4</td>
                                    <td>4</td>
                                    <td>1</td>
                                    <td>12</td>
                                    <td>6</td>
                                    <td>16</td>
                                </tr>
                                <tr>
                                    <td>Villarreal</td>
                                    <td>10</td>
                                    <td>3</td>
                                    <td>5</td>
                                    <td>2</td>
                                    <td>14</td>
                                    <td>11</td>
                                    <td>14</td>
                                </tr>
                                <tr>
                                    <td>Athletic Bilbao</td>
                                    <td>9</td>
                                    <td>4</td>
                                    <td>1</td>
                                    <td>4</td>
                                    <td>11</td>
                                    <td>9</td>
                                    <td>13</td>
                                </tr>
                                <tr>
                                    <td>Valencia</td>
                                    <td>10</td>
                                    <td>2</td>
                                    <td>5</td>
                                    <td>3</td>
                                    <td>10</td>
                                    <td>11</td>
                                    <td>11</td>
                                </tr>
                                <!-- Add more rows as needed -->
                            </tbody>
                        </table>
                    </div>

                    <div id="epl-table" style="display: none;">
                        <h3>EPL Points Table</h3>
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Team</th>
                                    <th>Played</th>
                                    <th>Won</th>
                                    <th>Drawn</th>
                                    <th>Lost</th>
                                    <th>Goals For</th>
                                    <th>Goals Against</th>
                                    <th>Points</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Manchester City</td>
                                    <td>9</td>
                                    <td>8</td>
                                    <td>0</td>
                                    <td>1</td>
                                    <td>25</td>
                                    <td>5</td>
                                    <td>24</td>
                                </tr>
                                <tr>
                                    <td>Liverpool</td>
                                    <td>10</td>
                                    <td>6</td>
                                    <td>3</td>
                                    <td>1</td>
                                    <td>20</td>
                                    <td>8</td>
                                    <td>21</td>
                                </tr>
                                <tr>
                                    <td>Chelsea</td>
                                    <td>9</td>
                                    <td>6</td>
                                    <td>1</td>
                                    <td>2</td>
                                    <td>17</td>
                                    <td>8</td>
                                    <td>19</td>
                                </tr>
                                <tr>
                                    <td>Manchester United</td>
                                    <td>10</td>
                                    <td>5</td>
                                    <td>3</td>
                                    <td>2</td>
                                    <td>18</td>
                                    <td>12</td>
                                    <td>18</td>
                                </tr>
                                <tr>
                                    <td>Arsenal</td>
                                    <td>9</td>
                                    <td>5</td>
                                    <td>2</td>
                                    <td>2</td>
                                    <td>15</td>
                                    <td>9</td>
                                    <td>17</td>
                                </tr>
                                <tr>
                                    <td>Tottenham Hotspur</td>
                                    <td>10</td>
                                    <td>4</td>
                                    <td>3</td>
                                    <td>3</td>
                                    <td>16</td>
                                    <td>12</td>
                                    <td>15</td>
                                </tr>
                                <tr>
                                    <td>West Ham United</td>
                                    <td>9</td>
                                    <td>5</td>
                                    <td>0</td>
                                    <td>4</td>
                                    <td>15</td>
                                    <td>11</td>
                                    <td>15</td>
                                </tr>
                                <tr>
                                    <td>Leicester City</td>
                                    <td>10</td>
                                    <td>4</td>
                                    <td>3</td>
                                    <td>3</td>
                                    <td>15</td>
                                    <td>14</td>
                                    <td>15</td>
                                </tr>
                                <!-- Add more rows as needed -->
                            </tbody>
                        </table>
                    </div>

                    <div id="ucl-table" style="display: none;">
                        <h3>UEFA Champions League Points Table</h3>
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Team</th>
                                    <th>Played</th>
                                    <th>Won</th>
                                    <th>Drawn</th>
                                    <th>Lost</th>
                                    <th>Goals For</th>
                                    <th>Goals Against</th>
                                    <th>Points</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Bayern Munich</td>
                                    <td>6</td>
                                    <td>4</td>
                                    <td>1</td>
                                    <td>1</td>
                                    <td>15</td>
                                    <td>8</td>
                                    <td>13</td>
                                </tr>
                                <tr>
                                    <td>Paris Saint-Germain</td>
                                    <td>6</td>
                                    <td>3</td>
                                    <td>2</td>
                                    <td>1</td>
                                    <td>14</td>
                                    <td>8</td>
                                    <td>11</td>
                                </tr>
                                <tr>
                                    <td>Real Madrid</td>
                                    <td>6</td>
                                    <td>3</td>
                                    <td>1</td>
                                    <td>2</td>
                                    <td>12</td>
                                    <td>9</td>
                                    <td>10</td>
                                </tr>
                                
                                <tr>
                                    <td>Bayern Munich</td>
                                    <td>6</td>
                                    <td>4</td>
                                    <td>1</td>
                                    <td>1</td>
                                    <td>15</td>
                                    <td>8</td>
                                    <td>13</td>
                                </tr>
                                <tr>
                                    <td>Liverpool</td>
                                    <td>10</td>
                                    <td>6</td>
                                    <td>3</td>
                                    <td>1</td>
                                    <td>20</td>
                                    <td>8</td>
                                    <td>21</td>
                                </tr>
                                <tr>
                                    <td>Chelsea</td>
                                    <td>9</td>
                                    <td>6</td>
                                    <td>1</td>
                                    <td>2</td>
                                    <td>17</td>
                                    <td>8</td>
                                    <td>19</td>
                                </tr>
                                <tr>
                                    <td>Manchester United</td>
                                    <td>10</td>
                                    <td>5</td>
                                    <td>3</td>
                                    <td>2</td>
                                    <td>18</td>
                                    <td>12</td>
                                    <td>18</td>
                                </tr>
                                <tr>
                                    <td>Arsenal</td>
                                    <td>9</td>
                                    <td>5</td>
                                    <td>2</td>
                                    <td>2</td>
                                    <td>15</td>
                                    <td>9</td>
                                    <td>17</td>
                                </tr>
                                <tr>
                                    <td>Tottenham Hotspur</td>
                                    <td>10</td>
                                    <td>4</td>
                                    <td>3</td>
                                    <td>3</td>
                                    <td>16</td>
                                    <td>12</td>
                                    <td>15</td>
                                </tr>
                                <tr>
                                    <td>West Ham United</td>
                                    <td>9</td>
                                    <td>5</td>
                                    <td>0</td>
                                    <td>4</td>
                                    <td>15</td>
                                    <td>11</td>
                                    <td>15</td>
                                </tr>
                                <tr>
                                    <td>Leicester City</td>
                                    <td>10</td>
                                    <td>4</td>
                                    <td>3</td>
                                    <td>3</td>
                                    <td>15</td>
                                    <td>14</td>
                                    <td>15</td>
                                </tr>
                                <!-- Add more rows as needed -->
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
        function showPointsTable(league) {
            // Hide all points tables
            document.getElementById('laliga-table').style.display = 'none';
            document.getElementById('epl-table').style.display = 'none';
            document.getElementById('ucl-table').style.display = 'none';

            // Show the selected points table
            document.getElementById(league + '-table').style.display = 'block';
        }
    </script>
</body>

</html>
