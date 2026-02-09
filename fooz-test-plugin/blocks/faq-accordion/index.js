const { registerBlockType } = wp.blocks;
const { __ } = wp.i18n;
const { RichText, InnerBlocks, useBlockProps } = wp.blockEditor;

// ---------------------------------
// FAQ Accordion (parent block)
// ---------------------------------

const ALLOWED_BLOCKS = [ 'fooz/faq-item' ];

registerBlockType( 'fooz/faq-accordion', {
    title: __( 'FAQ Accordion', 'fooz-test-plugin' ),
    icon: 'editor-help',
    category: 'widgets',
    attributes: {
        heading: {
            type: 'string',
            default: __( 'FAQ', 'fooz-test-plugin' ),
        },
    },

    edit: function ( props ) {
        const heading = props.attributes.heading;
        const setAttributes = props.setAttributes;
        const blockProps = useBlockProps();

        return wp.element.createElement(
            'section',
            Object.assign( {}, blockProps, { className: 'fooz-faq-accordion' } ),
            wp.element.createElement( RichText, {
                tagName: 'h2',
                value: heading,
                onChange: function ( value ) {
                    setAttributes( { heading: value } );
                },
                placeholder: __( 'FAQ heading…', 'fooz-test-plugin' ),
            } ),
            wp.element.createElement(
                'div',
                { className: 'fooz-faq-accordion__items' },
                wp.element.createElement( InnerBlocks, {
                    allowedBlocks: ALLOWED_BLOCKS,
                    renderAppender: InnerBlocks.ButtonBlockAppender,
                } )
            )
        );
    },

    save: function ( props ) {
        const heading = props.attributes.heading;
        const blockProps = useBlockProps.save( { className: 'fooz-faq-accordion' } );

        return wp.element.createElement(
            'section',
            blockProps,
            wp.element.createElement( RichText.Content, {
                tagName: 'h2',
                value: heading,
            } ),
            wp.element.createElement(
                'div',
                { className: 'fooz-faq-accordion__items' },
                wp.element.createElement( InnerBlocks.Content, null )
            )
        );
    },
} );

// ---------------------------------
// FAQ Item (child block)
// ---------------------------------

registerBlockType( 'fooz/faq-item', {
    title: __( 'FAQ Item', 'fooz-test-plugin' ),
    icon: 'info',
    category: 'widgets',
    parent: [ 'fooz/faq-accordion' ],
    attributes: {
        question: {
            type: 'string',
            source: 'html',
            selector: '.fooz-faq-item__question-text',
        },
        answer: {
            type: 'string',
            source: 'html',
            selector: '.fooz-faq-item__answer-text',
        },
    },

    edit: function ( props ) {
        const question = props.attributes.question;
        const answer = props.attributes.answer;
        const setAttributes = props.setAttributes;
        const blockProps = useBlockProps();

        return wp.element.createElement(
            'div',
            Object.assign( {}, blockProps, { className: 'fooz-faq-item' } ),
            wp.element.createElement(
                'div',
                { className: 'fooz-faq-item__question' },
				wp.element.createElement(
					'span',
					{ className: 'fooz-faq-item__number' }
				),
                wp.element.createElement( RichText, {
                    tagName: 'div',
                    className: 'fooz-faq-item__question-text',
                    value: question,
                    onChange: function ( value ) {
                        setAttributes( { question: value } );
                    },
                    placeholder: __( 'Question…', 'fooz-test-plugin' ),
                } )
            ),
            wp.element.createElement(
                'div',
                { className: 'fooz-faq-item__answer' },
                wp.element.createElement( RichText, {
                    tagName: 'div',
                    className: 'fooz-faq-item__answer-text',
                    value: answer,
                    onChange: function ( value ) {
                        setAttributes( { answer: value } );
                    },
                    placeholder: __( 'Answer…', 'fooz-test-plugin' ),
                } )
            )
        );
    },

    save: function ( props ) {
        const question = props.attributes.question;
        const answer = props.attributes.answer;

        return wp.element.createElement(
            'div',
            { className: 'fooz-faq-item', 'data-faq-item': true },
            wp.element.createElement(
                'button',
                { className: 'fooz-faq-item__question', type: 'button' },
                wp.element.createElement( 'span', { className: 'fooz-faq-item__number' } ),
                wp.element.createElement(
                    'span',
                    { className: 'fooz-faq-item__question-text' },
                    wp.element.createElement( RichText.Content, {
                        value: question,
                    } )
                ),
                wp.element.createElement( 'span', { className: 'fooz-faq-item__icon' } )
            ),
            wp.element.createElement(
                'div',
                { className: 'fooz-faq-item__answer' },
                wp.element.createElement( RichText.Content, {
                    tagName: 'div',
                    className: 'fooz-faq-item__answer-text',
                    value: answer,
                } )
            )
        );
    },
} );
