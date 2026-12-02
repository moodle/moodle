// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Initializes and handles events in the user menu.
 *
 * @module     core/usermenu
 * @copyright  2021 Moodle
 * @author     Mihail Geshoski <mihail@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {Carousel, Tooltip} from 'bootstrap';
import {space, enter, arrowLeft, arrowRight} from 'core/key_codes';
import {debounce} from 'core/utils';

/**
 * User menu constants.
 */
const selectors = {
    userMenu: '.usermenu',
    userMenuCarousel: '.usermenu #usermenu-carousel',
    userMenuCarouselItem: '.usermenu #usermenu-carousel .carousel-item',
    userMenuCarouselItemActive: '.usermenu #usermenu-carousel .carousel-item.active',
    userMenuCarouselNavigationLink: '.usermenu #usermenu-carousel .carousel-navigation-link',
    userMenuDropdown: '.usermenu .dropdown-menu',
    dropdownItem: '.dropdown-menu .dropdown-item',
};

/**
 * Register event listeners.
 */
const registerEventListeners = () => {
    const userMenu = document.querySelector(selectors.userMenu);
    const userMenuCarousel = document.querySelector(selectors.userMenuCarousel);
    let lastFocusedSubmenuLink = null;
    let focusTargetAfterSlide = null;

    // Handle the 'shown.bs.dropdown' event (Fired when the dropdown menu is fully displayed).
    userMenu.addEventListener('shown.bs.dropdown', () => {
        const activeCarouselItem = document.querySelector(selectors.userMenuCarouselItemActive);
        // Set the focus on the active carousel item.
        activeCarouselItem.focus();

        userMenu.querySelectorAll(selectors.userMenuCarouselItem).forEach(element => {
            // Resize all non-active carousel items to match the height and width of the current active (main)
            // carousel item to avoid sizing inconsistencies. This has to be done once the dropdown menu is fully
            // displayed ('shown.bs.dropdown') as the offsetWidth and offsetHeight cannot be obtained when the
            // element is hidden.
            if (!element.classList.contains('active')) {
                element.style.width = activeCarouselItem.offsetWidth + 'px';
                element.style.height = activeCarouselItem.offsetHeight + 'px';
            }
        });

        // Initialize the user menu truncation tooltips.
        initTruncationTooltips(userMenu);
    });

    // Handle click events in the user menu.
    userMenu.addEventListener('click', (e) => {
        // Handle click event on the carousel navigation (control) links in the user menu.
        const navigationLink = e.target.closest(selectors.userMenuCarouselNavigationLink);
        if (navigationLink) {
            carouselManagement(e, navigationLink);
        }
    });

    userMenu.addEventListener('keydown', e => {
        const navigationLink = e.target.closest(selectors.userMenuCarouselNavigationLink);

        // Handle keydown event on the carousel navigation (control) links in the user menu.
        if ((e.keyCode === space ||
            e.keyCode === enter) &&
            navigationLink) {
            e.preventDefault();
            carouselManagement(e, navigationLink);
            return;
        }

        const activeCarouselItem = userMenu.querySelector(selectors.userMenuCarouselItemActive);
        if (!activeCarouselItem?.contains(e.target) || (e.keyCode !== arrowLeft && e.keyCode !== arrowRight)) {
            return;
        }

        // Leave modified arrows, such as Alt+Left for browser back, to the browser.
        if (e.altKey || e.ctrlKey || e.metaKey || e.shiftKey) {
            return;
        }

        e.preventDefault();
        const isRtl = window.right_to_left();
        const backwardKey = isRtl ? arrowRight : arrowLeft;
        const forwardKey = isRtl ? arrowLeft : arrowRight;
        const isSubmenu = activeCarouselItem.classList.contains('submenu');

        if (e.keyCode === forwardKey && !isSubmenu && navigationLink) {
            carouselManagement(e, navigationLink);
        } else if (e.keyCode === backwardKey && isSubmenu) {
            const backLink = activeCarouselItem.querySelector(selectors.userMenuCarouselNavigationLink);
            if (backLink) {
                carouselManagement(e, backLink);
            }
        }
    });

    // Handle the resize event to (re)initialize the user menu tooltips truncation.
    window.addEventListener('resize', debounce(() => initTruncationTooltips(userMenu), 400));

    /**
     * We do the same actions here even if the caller was a click or button press.
     *
     * @param {Event} e The triggering event.
     * @param {HTMLElement} navigationLink The carousel navigation link.
     */
    const carouselManagement = (e, navigationLink) => {
        // By default the user menu dropdown element closes on a click event. This behaviour is not desirable
        // as we need to be able to navigate through the carousel items (submenus of the user menu) within the
        // user menu. Therefore, we need to prevent the propagation of this event and then manually call the
        // carousel transition.
        e.stopPropagation();
        e.preventDefault();

        // The id of the targeted carousel item.
        const targetedCarouselItemId = navigationLink.dataset.carouselTargetId;
        const targetedCarouselItem = userMenu.querySelector('#' + targetedCarouselItemId);
        if (targetedCarouselItemId === 'carousel-item-main') {
            focusTargetAfterSlide = lastFocusedSubmenuLink;
            lastFocusedSubmenuLink = null;
        } else {
            lastFocusedSubmenuLink = navigationLink;
            focusTargetAfterSlide = null;
        }

        // Get the position (index) of the targeted carousel item within the parent container element.
        const index = Array.from(targetedCarouselItem.parentNode.children).indexOf(targetedCarouselItem);
        // Navigate to the targeted carousel item.
        Carousel.getOrCreateInstance(userMenuCarousel).to(index);
    };

    // Handle the 'hide.bs.dropdown' event (Fired when the dropdown menu is being closed).
    userMenu.addEventListener('hide.bs.dropdown', () => {
        // Reset the state once the user menu dropdown is closed and return back to the first (main) carousel item
        // if necessary.
        lastFocusedSubmenuLink = null;
        focusTargetAfterSlide = null;
        Carousel.getOrCreateInstance(userMenuCarousel).to(0);
    });

    // Handle the 'slid.bs.carousel' event (Fired when the carousel has completed its slide transition).
    userMenuCarousel?.addEventListener('slid.bs.carousel', () => {
        const activeCarouselItem = userMenu.querySelector(selectors.userMenuCarouselItemActive);
        // Set the focus on the newly activated carousel item.
        (focusTargetAfterSlide || activeCarouselItem).focus();
        focusTargetAfterSlide = null;
    });
};

/**
 * Initialize the user menu truncation tooltips.
 *
 * @param {HTMLElement} userMenu The user menu element.
 */
const initTruncationTooltips = (userMenu) => {
    // Truncation tooltips are only initialized when the user menu dropdown is open.
    const dropdownMenu = userMenu.querySelector(selectors.userMenuDropdown);
    if (!dropdownMenu.classList.contains('show')) {
        return;
    }

    const userMenuDropdownItems = userMenu.querySelectorAll(selectors.dropdownItem);
    userMenuDropdownItems.forEach(item => {
        const existingTooltip = Tooltip.getInstance(item);
        if (item.offsetWidth < item.scrollWidth) {
            if (!existingTooltip) {
                new Tooltip(item, {title: item.textContent, placement: 'left'});
            }
        } else {
            existingTooltip?.dispose();
        }

        // Remove the aria-describedby attribute from the dropdown item once the tooltip is inserted into the DOM.
        // That prevents the screen readers from reading the content twice (once from the dropdown item and once from the tooltip).
        item.addEventListener('inserted.bs.tooltip', () => {
            item.removeAttribute('aria-describedby');
        });
    });
};

/**
 * Initialize the user menu.
 */
const init = () => {
    registerEventListeners();
};

export default {
    init: init,
};
