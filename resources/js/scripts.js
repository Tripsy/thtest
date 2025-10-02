executeFormFetch = async (contextElement, fetchUrl, fetchBody, handleOk) => {
    try {
        const response = await fetch(fetchUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
            },
            credentials: 'same-origin',
            body: fetchBody
        });

        const responseBody = await response.json();

        console.log('API Response:', responseBody);

        if (!response.ok) {
            handleError(contextElement, response.status, responseBody);

            return;
        }

        await handleOk(contextElement, responseBody);
    } catch (error) {
        handleFormMessage(contextElement, error);
    }
}

handleFormMessage = (contextElement, message) => {
    if (!message) {
        return;
    }

    console.error('handleFormMessage', message);

    contextElement.querySelector('.form-message').textContent = message instanceof Error ? message.message : message;
}

formFormErrors = (errors) => {
    let errorString = '';

    if (typeof errors === 'object') {
        const errorMessages = [];

        // Handle object format: {"field": ["error1", "error2"]}
        if (!Array.isArray(errors)) {
            for (const [field, messages] of Object.entries(errors)) {
                if (Array.isArray(messages)) {
                    messages.forEach(message => {
                        errorMessages.push(`- ${message}`);
                    });
                } else {
                    errorMessages.push(`- ${messages}`);
                }
            }
        }
        // Handle array format: ["error1", "error2"]
        else {
            errors.forEach(message => {
                errorMessages.push(`- ${message}`);
            });
        }

        errorString = errorMessages.join('<br/>');
    }
    // Handle string format
    else if (typeof errors === 'string') {
        errorString = `- ${errors}`;
    }

    return errorString;
}

handleFormErrors = (contextElement, errors) => {
    if (!errors) {
        return;
    }

    console.error('handleFormErrors', errors);

    contextElement.querySelector('.form-errors').innerHTML = formFormErrors(errors);
}

handleError = (contextElement, httpStatus, { status, message, errors }) => {
    console.log('handleError', { httpStatus, status, message, errors });

    handleFormMessage(contextElement, message || 'Something went wrong on form submission');
    handleFormErrors(contextElement, errors);
}
