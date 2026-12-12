<style>
    /* Mobile: any grid with class "hs-scroll" becomes a horizontal swipe row. Tablet/desktop keep the grid. */
    @media (max-width: 767px) {
        .hs-scroll {
            display: flex;
            gap: 1rem;
            margin-inline: -1rem;
            padding: 0.25rem 1rem 1.25rem;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-padding-inline: 1rem;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .hs-scroll::-webkit-scrollbar {
            display: none;
        }

        .hs-scroll>* {
            flex: 0 0 85%;
            max-width: 22rem;
            scroll-snap-align: start;
        }
    }
</style>