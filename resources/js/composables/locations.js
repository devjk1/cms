export function useLocations() {
    const defaultLocation = () => {
        return {
            location_id: null,
            location_city_id: null,
            location_state_id: null,
            location_country_id: null,
            location_city: "",
            location_state: "",
            location_country: "",
        };
    };
    const setLocation = (location, target) => {
        if (location) {
            resetLocation(target);

            target.location_id = location.id;
            if (location.city) {
                target.location_city_id = location.city.id;
                target.location_city = location.city.name;
            }
            if (location.state) {
                target.location_state_id = location.state.id;
                target.location_state = location.state.name;
            }
            if (location.country) {
                target.location_country_id = location.country.id;
                target.location_country = location.country.name;
            }
        }
    };
    const setState = (state, target) => {
        if (state) {
            target.location_state_id = state.id;
            target.location_state = state.name;
        }
    };
    const setCountry = (country, target) => {
        if (country) {
            target.location_country_id = country.id;
            target.location_country = country.name;
        }
    };
    const resetLocation = (target) => {
        target.location_id = null;
        target.location_city_id = null;
        target.location_state_id = null;
        target.location_country_id = null;
        target.location_city = "";
        target.location_state = "";
        target.location_country = "";
    };
    const locationToString = (city, state, country) => {
        let result = "";
        if (city) result += `${city}, `;
        if (state) result += `${state}, `;
        if (country) result += country;
        return result;
    };
    return {
        defaultLocation,
        setLocation,
        setState,
        setCountry,
        resetLocation,
        locationToString,
    };
}
