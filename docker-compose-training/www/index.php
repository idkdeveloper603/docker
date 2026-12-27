<html>
 <head>
  <title>Hello...</title>

  <meta charset="utf-8">

  <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>
  <script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

</head>
<body>
    <div class="container">
        <h1>Hi! I'm happy</h1>

        <h3>MySQL (Person)</h3>
        <?php
        $conn = mysqli_connect('db', 'user', 'test', 'myDb');

        if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
        } else {
            $query = "SELECT * FROM Person";
            $result = mysqli_query($conn, $query);

            echo '<table class="table table-striped">';
            echo '<thead><tr><th></th><th>id</th><th>name</th></tr></thead>';
            while ($value = $result->fetch_array(MYSQLI_ASSOC)) {
                echo '<tr>';
                echo '<td><a href="#"><span class="glyphicon glyphicon-search"></span></a></td>';
                echo '<td>' . $value['id'] . '</td>';
                echo '<td>' . $value['name'] . '</td>';
                echo '</tr>';
            }
            echo '</table>';

            $result->close();
            mysqli_close($conn);
        }
        ?>

        <h3>PostgreSQL (users_pg)</h3>
        <?php
        $pg_conn = pg_connect("host=postgresql port=5432 dbname=pgDb user=pguser password=pgpass");

        if (!$pg_conn) {
            echo "Failed to connect to PostgreSQL.";
        } else {
            $pg_result = pg_query($pg_conn, "SELECT * FROM users_pg");

            echo '<table class="table table-striped">';
            echo '<thead><tr><th></th><th>id</th><th>name</th></tr></thead>';
            while ($row = pg_fetch_assoc($pg_result)) {
                echo '<tr>';
                echo '<td><a href="#"><span class="glyphicon glyphicon-search"></span></a></td>';
                echo '<td>' . $row['id'] . '</td>';
                echo '<td>' . $row['name'] . '</td>';
                echo '</tr>';
            }
            echo '</table>';

            pg_free_result($pg_result);
            pg_close($pg_conn);
        }
        ?>
    </div>
</body>
</html>
