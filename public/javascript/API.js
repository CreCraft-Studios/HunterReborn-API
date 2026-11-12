API = (function(){

    const ENDPOINT = Object.freeze({
        PROFILE: Object.freeze({
            GET_PROFILE: 100,
            SET_DISPLAY_NAME:101,
            LOGOUT:102,
            PURCHASE: 103
        }),
        STORE: Object.freeze({
            GET_CATALOG: 200,
            GET_ITEMS: 201,
            GET_CATEGORIES: 202
        })
    });

    function getURLAndMethod(e) {
        switch(e) {
            case ENDPOINT.PROFILE.GET_PROFILE:
                return {
                    Url: `account/get_profile`,
                    Method: "POST",
                    excludeCredentials: false
                };

            case ENDPOINT.PROFILE.SET_DISPLAY_NAME:
                return {
                    Url: 'account/set_display_name',
                    Method: "POST",
                    excludeCredentials: false
                };

                case ENDPOINT.PROFILE.LOGOUT:
                    return {
                        Url: 'account/logout',
                        Method:"POST",
                    excludeCredentials: false
                    }

                    case ENDPOINT.PROFILE.PURCHASE:
                        return {
                            Url: 'v1/Inventory/buy',
                            Method:"POST",
                            excludeCredentials: false
                        }

            case ENDPOINT.STORE.GET_CATALOG:
                return {
                    Url: 'json/catalog.json',
                    Method: "GET",
                    excludeCredentials: true
                }

            case ENDPOINT.STORE.GET_ITEMS:
                return {
                    Url:"json/items.json",
                    Method:"GET",
                    excludeCredentials: true
                }

                case ENDPOINT.STORE.GET_CATEGORIES:
                    return {
                        Url:"json/category.json",
                        excludeCredentials: true
                    }
        }
    }

    async function send(api, params=null) {
        const data = getURLAndMethod(api);
        const options = {
            method: data.Method
        };

        if (!data.excludeCredentials)
            options.credentials="include";

        if (params!==null) {
            const values = new URLSearchParams();

            for(const [key, value] of Object.entries(params)) {
                if (value!==undefined && value!==null)
                    values.append(key, value);
            }

            options.body=values;
        }

        const res = await fetch(`https://api-hr.crecraftstudios.com/${data.Url}`, options);
        return await res.json();
    }

    
    return {
        send,
        ENDPOINT
    };

})();