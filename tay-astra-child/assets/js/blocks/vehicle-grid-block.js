// Block for vehicle grid
( function( blocks, element, editor ) {
    var el = element.createElement;
    var RichText = editor.RichText;

    blocks.registerBlockType( 'ttu/vehicles-grid', {
        title: 'Vehicles Grid',
        icon: 'car',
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
                    'Taylon Transfer Vehicles Grid - Displays available vehicles for booking'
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