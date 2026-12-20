<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('stats:send-daily')->daily();