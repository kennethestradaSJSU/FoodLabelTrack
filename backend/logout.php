<?php

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/json.php";

requirePost();

logoutUser();
respond(200, ["ok" => true]);
