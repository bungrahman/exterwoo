jQuery(document).ready(function($) {
    var container = $('#exterwoo-repeater-container');
    var addButton = $('#exterwoo-add-row');

    addButton.on('click', function(e) {
        e.preventDefault();
        var index = container.children('.exterwoo-repeater-row').length;
        var row = `
            <div class="exterwoo-repeater-row" style="border: 1px solid #ddd; padding: 10px; margin-bottom: 5px;">
                <p>
                    <label>Button Text</label>
                    <input type="text" name="_exterwoo_custom_buttons[${index}][text]" value="" class="short">
                </p>
                <p>
                    <label>URL</label>
                    <input type="text" name="_exterwoo_custom_buttons[${index}][url]" value="" class="regular-text">
                </p>
                <button type="button" class="button exterwoo-remove-row">Remove</button>
            </div>
        `;
        container.append(row);
    });

    container.on('click', '.exterwoo-remove-row', function(e) {
        e.preventDefault();
        $(this).closest('.exterwoo-repeater-row').remove();
        
        // Renumber indices to maintain array integrity on save
        container.children('.exterwoo-repeater-row').each(function(idx) {
            $(this).find('input').each(function() {
                var name = $(this).attr('name');
                if (name) {
                    name = name.replace(/\[\d+\]/, '[' + idx + ']');
                    $(this).attr('name', name);
                }
            });
        });
    });
});
