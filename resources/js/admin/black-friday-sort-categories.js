$("#categories").selectize({
    plugins: ['drag_drop', 'remove_button'],
    searchField: ['text'],
    searchPlaceholder: "Търсене...",
    removeButton: true,
    hideSelected: true,
    respect_word_boundaries: false,
});
