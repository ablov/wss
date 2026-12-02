<?php

$redis = new Redis();

echo var_dump($redis->connect('127.0.0.1', 6379));
