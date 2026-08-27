#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

if [[ -f .env ]]; then
  set -a
  # shellcheck disable=SC1091
  source .env
  set +a
fi

: "${WORDPRESS_TITLE:=ProPress Local}"
: "${WORDPRESS_ADMIN_USER:=admin}"
: "${WORDPRESS_ADMIN_PASSWORD:=admin}"
: "${WORDPRESS_ADMIN_EMAIL:=admin@example.test}"
: "${ACTIVE_THEME:=propress-corporate}"

docker compose up -d --build db wordpress mailpit

wp() {
  docker compose run --rm wpcli "$@"
}

for attempt in $(seq 1 40); do
  if wp db check >/dev/null 2>&1; then break; fi
  sleep 3
  if [[ "$attempt" == "40" ]]; then echo "Database did not become ready" >&2; exit 1; fi
done

if ! wp core is-installed >/dev/null 2>&1; then
  wp core install \
    --url="http://localhost:${WORDPRESS_PORT:-8080}" \
    --title="$WORDPRESS_TITLE" \
    --admin_user="$WORDPRESS_ADMIN_USER" \
    --admin_password="$WORDPRESS_ADMIN_PASSWORD" \
    --admin_email="$WORDPRESS_ADMIN_EMAIL" \
    --skip-email
fi

wp plugin activate propress-blocks
wp theme activate "$ACTIVE_THEME"
wp rewrite structure '/%postname%/' --hard
wp option update blogdescription 'Open-source WordPress foundation by Pro-Solutions.net'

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
ensure_page 'About' 'about' '<!-- wp:heading --><h2>About this demonstration</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Replace this content with approved project copy.</p><!-- /wp:paragraph -->' >/dev/null
ensure_page 'Services' 'services' '<!-- wp:heading --><h2>Services</h2><!-- /wp:heading --><!-- wp:pattern {"slug":"propress-foundation/service-cards"} /-->' >/dev/null
insights_id="$(ensure_page 'Insights' 'insights' '')"
ensure_page 'Contact' 'contact' '<!-- wp:pattern {"slug":"propress-foundation/contact"} /-->' >/dev/null
wp option update show_on_front page
wp option update page_on_front "$home_id"
wp option update page_for_posts "$insights_id"

if [[ "$(wp post list --post_type=post --format=count)" -lt 3 ]]; then
  wp post create --post_type=post --post_status=publish --post_title='Design tokens as a contract' --post_content='<p>Semantic tokens keep parent and child themes aligned.</p>'
  wp post create --post_type=post --post_status=publish --post_title='Patterns before proprietary blocks' --post_content='<p>Core blocks preserve portability and editor familiarity.</p>'
  wp post create --post_type=post --post_status=publish --post_title='A practical parent update checklist' --post_content='<p>Test supported child themes before deploying a parent release.</p>'
fi

echo "ProPress is ready at http://localhost:${WORDPRESS_PORT:-8080}"
