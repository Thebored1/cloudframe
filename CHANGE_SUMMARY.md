# Change Summary (2026-04-07)

This bundle includes the following changed files and their locations:

1. resources/views/website/layouts/main.blade.php
   - Conditionally hides the global header when a page sets @section('hide_header', true).

2. resources/views/website/isg_awards.blade.php
   - Sets @section('hide_header', true) to remove the navbar on /isgawards.

3. resources/views/website/layouts/includes/footer.blade.php
   - Removes the Resources column from the footer and adjusts the grid from 5 to 4 columns.

4. resources/views/website/home.blade.php
   - Adds a darker overlay over the Vanta hero background (40%).
   - Increases Vanta rings spin speed via a speed boost multiplier.
   - Adds a text shadow to the hero title for readability.
