import {
	createElement,
	Component,
	Fragment,
	memo,
	useMemo,
	useRef,
	useState
} from '@wordpress/element'
import GenericOptionType from './GenericOptionType'
import GenericContainerType from './GenericContainerType'
import { flattenOptions } from './helpers/get-value-from-input'

const OptionsSearch = ({ search, value, onChange }) => {
	const inputRef = useRef(null)

	const clearSearch = () => {
		onChange('')
		inputRef.current.focus()
	}

	return (
		<div className="ct-control" data-divider="bottom">
			<div className="ct-option-input ct-option-search">
				<svg
					aria-hidden="true"
					width="12"
					height="12"
					viewBox="0 0 15 15"
				>
					<path d="M14.8,13.7L12,11c0.9-1.2,1.5-2.6,1.5-4.2c0-3.7-3-6.8-6.8-6.8S0,3,0,6.8s3,6.8,6.8,6.8c1.6,0,3.1-0.6,4.2-1.5l2.8,2.8c0.1,0.1,0.3,0.2,0.5,0.2s0.4-0.1,0.5-0.2C15.1,14.5,15.1,14,14.8,13.7z M1.5,6.8c0-2.9,2.4-5.2,5.2-5.2S12,3.9,12,6.8S9.6,12,6.8,12S1.5,9.6,1.5,6.8z" />
				</svg>

				<input
					ref={inputRef}
					type="text"
					role="searchbox"
					aria-label={search.label}
					autoComplete="off"
					placeholder={search.label}
					value={value}
					onChange={({ target }) => onChange(target.value)}
					onKeyDown={(event) => {
						if (event.key === 'Escape' && value) {
							event.preventDefault()
							event.stopPropagation()
							clearSearch()
						}
					}}
				/>

				{value && (
					<button
						type="button"
						className="ct-reset-styles"
						aria-label={search.clear}
						onClick={clearSearch}
					>
						<svg aria-hidden="true" viewBox="0 0 24 24">
							<path d="M12 13.06l3.712 3.713 1.061-1.06L13.061 12l3.712-3.712-1.06-1.06L12 10.938 8.288 7.227l-1.061 1.06L10.939 12l-3.712 3.712 1.06 1.061L12 13.061z" />
						</svg>
					</button>
				)}
			</div>
		</div>
	)
}

const OptionsPanel = (props) => {
	let {
		options,
		value,
		onChange, // default | customizer

		// (values) => {}
		//
		// Optional, provided only in some cases. Used to update multiple
		// values at once.
		// Not supported in customizer since we have to update values one
		// by one there.
		onChangeMultiple = null,

		// default | taxonomy | gutenberg
		purpose = 'default',

		hasRevertButton = true,
		renderOptions = null,
		parentValue,
		search
	} = props

	const [searchTerm, setSearchTerm] = useState('')

	if (renderOptions) {
		return renderOptions({
			value,
			onChange
		})
	}

	let SlotFillProvider = null

	if (window.wp.components) {
		SlotFillProvider = window.wp.components.SlotFillProvider
	}

	const renderingChunks = useMemo(() => {
		const localOptions = flattenOptions(options)

		return [
			...(localOptions.__CT_KEYS_ORDER__
				? Object.keys(localOptions.__CT_KEYS_ORDER__)
						.map((orderKey) => parseInt(orderKey, 10))
						.sort((a, b) => a - b)
						.map(
							(orderKey) =>
								localOptions.__CT_KEYS_ORDER__[orderKey]
						)
				: Object.keys(localOptions))
		]
			.filter((id) => id !== '__CT_KEYS_ORDER__')
			.map((id) => ({
				...localOptions[id],
				id
			}))
			.reduce((chunksHolder, currentOptionDescriptor, index) => {
				if (chunksHolder.length === 0) {
					return [[currentOptionDescriptor]]
				}

				let lastChunk = chunksHolder[chunksHolder.length - 1]

				if (
					((lastChunk[0].options &&
						lastChunk[0].type === currentOptionDescriptor.type) ||
						currentOptionDescriptor.type === 'ct-tab-group' ||
						currentOptionDescriptor.type === 'ct-tab-group-sync') &&
					/**
					 * Do not group rendering chunks for boxes
					 */
					currentOptionDescriptor.type !== 'box' &&
					/**
					 * Do not group rendering chunks for ct-popup's
					 */
					currentOptionDescriptor.type !== 'ct-popup'
				) {
					return [
						...chunksHolder.slice(0, -1),
						[...lastChunk, currentOptionDescriptor]
					]
				}

				return [...chunksHolder, [currentOptionDescriptor]]
			}, [])
	}, [options])

	const query = searchTerm.trim().toLocaleLowerCase()
	const matchesSearch = (option) =>
		String(option.label ?? '')
			.toLocaleLowerCase()
			.includes(query)
	const visibleChunks =
		search && query
			? renderingChunks.filter((chunk) => chunk.some(matchesSearch))
			: renderingChunks

	const finalResult = visibleChunks.map((renderingChunk) => {
		/**
		 * We are dealing with a container
		 */
		if (
			renderingChunk[0].options ||
			renderingChunk[0].type === 'ct-tab-group-sync'
		) {
			return (
				<GenericContainerType
					key={renderingChunk[0].id}
					value={value}
					parentValue={parentValue}
					renderingChunk={renderingChunk}
					onChange={onChange}
					onChangeMultiple={onChangeMultiple}
					purpose={purpose}
					hasRevertButton={hasRevertButton}
				/>
			)
		}

		/**
		 * We have a regular option type here
		 */
		return (
			<GenericOptionType
				hasRevertButton={hasRevertButton}
				purpose={purpose}
				key={renderingChunk[0].id}
				id={renderingChunk[0].id}
				value={value[renderingChunk[0].id]}
				values={value}
				option={renderingChunk[0]}
				onChangeFor={(id, newValue) => onChange(id, newValue)}
				onChange={(newValue) =>
					onChange(renderingChunk[0].id, newValue)
				}
			/>
		)
	})

	const content = search ? (
		<>
			<OptionsSearch
				search={search}
				value={searchTerm}
				onChange={setSearchTerm}
			/>

			<div role="status">
				{!visibleChunks.length && (
					<div className="ct-control ct-option-search-empty">
						{search.empty}
					</div>
				)}
			</div>

			{finalResult}
		</>
	) : (
		finalResult
	)

	return window.wp.components ? (
		<SlotFillProvider>{content}</SlotFillProvider>
	) : (
		content
	)
}

export default OptionsPanel
