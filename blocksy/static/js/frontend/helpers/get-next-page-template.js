const PLACEHOLDER = '{{#}}'

/**
 * Turn the "next" link into a path template for InfiniteScroll.
 *
 * The address stays encoded, only the placeholder is restored. Decoding all of
 * it would turn encoded characters from a parameter value into separators.
 *
 * Returns null when the link has no paged param, as with pretty permalinks.
 */
export const getNextPageTemplate = (href) => {
	const url = new URL(href)

	const pagedKeys = [...url.searchParams.keys()].filter(
		(key) => key === 'paged' || key.endsWith('_paged')
	)

	if (pagedKeys.length === 0) {
		return null
	}

	const nextPage = parseInt(url.searchParams.get(pagedKeys[0]), 10)

	pagedKeys.forEach((key) => url.searchParams.set(key, PLACEHOLDER))

	return {
		path: url
			.toString()
			.replace(encodeURIComponent(PLACEHOLDER), PLACEHOLDER),
		nextPage
	}
}
