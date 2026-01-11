document.addEventListener('livewire:initialized', () => {
    Livewire.hook("morph.updated", () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth",
        });
    });
});
