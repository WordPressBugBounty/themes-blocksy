import { isHtmlResponse } from './is-html-response'

const withType = (type) => ({ headers: new Map([['content-type', type]]) })

describe('isHtmlResponse', () => {
	it('accepts an HTML page', () => {
		expect(isHtmlResponse(withType('text/html'))).toBe(true)
		expect(isHtmlResponse(withType('text/html; charset=UTF-8'))).toBe(true)
		expect(isHtmlResponse(withType('Text/HTML;charset=utf-8'))).toBe(true)
	})

	it('rejects other content types', () => {
		expect(isHtmlResponse(withType('application/json'))).toBe(false)
		expect(isHtmlResponse(withType('text/plain'))).toBe(false)
		expect(isHtmlResponse(withType('text/html-other'))).toBe(false)
		expect(
			isHtmlResponse(withType('application/json; type=text/html'))
		).toBe(false)
	})

	it('rejects a response without a content type', () => {
		expect(isHtmlResponse({ headers: new Map() })).toBe(false)
	})
})
