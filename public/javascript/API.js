API = (function(){

    const ENDPOINT = Object.freeze({
        PROFILE: Object.freeze({
            GET_PROFILE: 0,
            SET_DISPLAY_NAME:1
        })
    });

    function getURLAndMethod(e) {
        switch(e) {
            case ENDPOINT.PROFILE.GET_PROFILE:
                return {
                    Url: `account/get_profile`,
                    Method: "POST"
                };

            case ENDPOINT.PROFILE.SET_DISPLAY_NAME:
                return {
                    Url: 'account/set_display_name',
                    Method: "POST"
                };
        }
    }

    async function send(api, params=null) {
        const data = getURLAndMethod(api);
        const options = {
            method: data.Method,
            credentials: "include"
        };

        if (params!==null) {
            const values = new URLSearchParams();

            for(const [key, value] of Object.entries(params)) {
                if (value!==undefined && value!==null)
                    values.append(key, value);
            }

            options.body=values;
        }

        const res = await fetch(`http://localhost:82/${data.Url}`, options);
        return await res.json();
    }

    
    return {
        send,
        ENDPOINT
    };

})();