import { getNextPageTemplate } from './get-next-page-template'

// The library fills in the page number the same way.
const getPageUrl = (href) =>
	new URL(getNextPageTemplate(href).path.replace('{{#}}', 3))

describe('getNextPageTemplate', () => {
	it('replaces the page number with the placeholder', () => {
		expect(getNextPageTemplate('http://localhost/?paged=2')).toEqual({
			path: 'http://localhost/?paged={{#}}',
			nextPage: 2
		})

		expect(
			getNextPageTemplate('http://localhost/blog/?a=b&query_paged=4')
		).toEqual({
			path: 'http://localhost/blog/?a=b&query_paged={{#}}',
			nextPage: 4
		})
	})

	it('keeps separators inside a parameter value encoded', () => {
		const { searchParams, hash } = getPageUrl(
			'http://localhost/?paged=2&x=1%26y%3D2%23z'
		)

		expect(searchParams.get('paged')).toBe('3')
		expect(searchParams.get('x')).toBe('1&y=2#z')
		expect(searchParams.has('y')).toBe(false)
		expect(hash).toBe('')
	})

	it('keeps a search term intact', () => {
		const { searchParams } = getPageUrl(
			'http://localhost/?paged=2&s=caf%C3%A9+50%25+C%2B%2B+%26+co'
		)

		expect(searchParams.get('s')).toBe('café 50% C++ & co')
	})

	it('returns null without a paged param', () => {
		expect(getNextPageTemplate('http://localhost/page/2/?s=a')).toBe(null)
	})
})
