erDiagram
	urls }o--|| users : references
	link_clicks }o--|| urls : references

	users {
		BIGINT id
		VARCHAR(255) name
		VARCHAR(255) email
		VARCHAR(255) password
	}

	urls {
		BIGINT id
		VARCHAR(255) shortcode
		BIGINT user_id
		VARCHAR(255) destination_url
		VARCHAR(255) status
		VARCHAR(255) expires_at
		DATETIME created_at
		DATETIME updated_at
	}

	link_clicks {
		BIGINT id
		BIGINT url_id
		VARCHAR(255) visitor_hash
		DATETIME clicked_at
	}