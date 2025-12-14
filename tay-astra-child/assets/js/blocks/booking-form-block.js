// Block for booking form
( function( blocks, element, editor ) {
    var el = element.createElement;
    var RichText = editor.RichText;

    blocks.registerBlockType( 'ttu/booking-form', {
        title: 'Booking Form',
        icon: 'calendar',
        category: 'widgets',
        attributes: {
            title: {
                type: 'string',
                source: 'html',
                selector: 'h2',
            }
        },
        edit: function( props ) {
            var attributes = props.attributes;
            var setAttributes = props.setAttributes;

            return el(
                'div',
                { className: props.className },
                el(
                    RichText,
                    {
                        tagName: 'h2',
                        placeholder: 'Enter title...',
                        value: attributes.title,
                        onChange: function( value ) {
                            setAttributes( { title: value } );
                        },
                    }
                ),
                el(
                    'p',
                    {},
                    'Taylon Transfer Booking Form - Allows users to book transfers'
                )
            );
        },
        save: function( props ) {
            // This block is rendered via PHP
            return null;
        },
    } );
} )(
    window.wp.blocks,
    window.wp.element,
    window.wp.editor
);