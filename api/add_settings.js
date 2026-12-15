export async function addSettings(table, name, desc, color) {
    const settingsData = {
        table: table,
        name: name,
        desc: desc,
        color: color
    };

    try {
        const response = await fetch('api/add_settings.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(settingsData)
        });
                // Tjek om HTTP-statuskoden er ok (f.eks. 200 OK)
        if (!response.ok) {
            throw new Error(`HTTP fejl! Status: ${response.status}`);
        }

        const result = await response.json();
        return result;

    } catch (error) {
        console.error('Fejl i addSettings API-kald:', error);
        // Returner false (eller kast fejlen videre), så din handleCreateUserSubmit ved det gik galt
        return false;
    }
}