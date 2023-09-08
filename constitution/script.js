jQuery(document).ready(function() {
    jQuery('.tabs .tab-links a').on('click', function(e) {
        // sets currentAttrValue to the href attribute of the clicked item
        var currentAttrValue = jQuery(this).attr('href');

        // shows item with the currentAttrValue, then hides all other items with class .tabs
        jQuery(currentAttrValue).show().siblings().hide();
        // for css: adds "active" class to tab item, which changes the color
        jQuery(this).parent('li').addClass('active').siblings().removeClass('active');

        e.preventDefault();
    });
});