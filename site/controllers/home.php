<?php

return function (\Kirby\Cms\App $kirby) {
    $kirby->response()->cache(false);
};
