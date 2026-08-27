#!/usr/bin/env bash
set -euo pipefail

wp() {
  npx wp-env run cli wp "$@"
}

wp plugin activate propress-blocks
wp theme activate propress-corporate
wp rewrite structure '/%postname%/' --hard

ensure_page() {
  local title="$1" slug="$2" content="$3"
  local id
  id="$(wp post list --post_type=page --name="$slug" --field=ID --format=ids)"
  if [[ -z "$id" ]]; then
    wp post create --post_type=page --post_status=publish --post_title="$title" --post_name="$slug" --post_content="$content" --porcelain
  else
    echo "$id"
  fi
}

home_id="$(ensure_page 'Home' 'home' '')"
ensure_page 'About' 'about' '<p>About ProPress.</p>' >/dev/null
ensure_page 'Services' 'services' '<p>Services demonstration.</p>' >/dev/null
insights_id="$(ensure_page 'Insights' 'insights' '')"
ensure_page 'Contact' 'contact' '<p>Contact demonstration.</p>' >/dev/null
wp option update show_on_front page
wp option update page_on_front "$home_id"
wp option update page_for_posts "$insights_id"

if [[ "$(wp post list --post_type=post --format=count)" -lt 3 ]]; then
  wp post create --post_type=post --post_status=publish --post_title='Design tokens as a contract' --post_content='<p>Semantic tokens keep parent and child themes aligned.</p>'
  wp post create --post_type=post --post_status=publish --post_title='Patterns before proprietary blocks' --post_content='<p>Core blocks preserve portability.</p>'
  wp post create --post_type=post --post_status=publish --post_title='Parent update checklist' --post_content='<p>Test supported children before release.</p>'
fi
