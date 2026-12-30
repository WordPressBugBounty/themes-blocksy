export const isHtmlResponse = (response) =>
	/^text\/html\s*(;|$)/i.test(response.headers.get('content-type') || '')
