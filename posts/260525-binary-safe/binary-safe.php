<?php

declare(strict_types=1);

$bytes = "a\0b";
printf("Length with NUL: %d byte(s)\n", strlen($bytes));
printf("Byte after NUL: %s\n", substr($bytes, 2));
printf("UTF-8 length of é: %d byte(s)\n", strlen("é"));
