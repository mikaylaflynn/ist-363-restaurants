<?php
add_theme_support('post-thumbnails');
remove_filter ('the_excerpt', 'wpautop'); // removes the default paragraph tags from the excerpt
