jQuery(function($){
    $('.sellzy-search-input').on('input', function(){
        const q = $(this).val();
        const box = $(this).siblings('.sellzy-search-results');
        if(q.length < 2){
            box.empty();
            return;
        }
        box.html('<div>Searching for: <strong>' + q + '</strong></div>');
    });
});
