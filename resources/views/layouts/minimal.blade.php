// Обновленный обработчик формы
document.getElementById("addTaskForm").addEventListener("submit", async function(e) {
    e.preventDefault();
    const input = document.getElementById("taskInput");
    const errorDiv = document.getElementById("formError");
    
    if (!input.value.trim()) {
        errorDiv.textContent = "Please enter a task";
        return;
    }
    
    errorDiv.textContent = "";
    
    try {
        const csrfToken = document.querySelector("meta[name=\"csrf-token\"]").content;
        console.log("CSRF Token:", csrfToken);
        console.log("Sending:", { title: input.value });
        
        // Сначала попробуем простой API
        const response = await fetch("/simple-tasks", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify({ title: input.value })
        });
        
        console.log("Response status:", response.status);
        console.log("Response headers:", [...response.headers.entries()]);
        
        const text = await response.text();
        console.log("Response text:", text);
        
        try {
            const result = JSON.parse(text);
            console.log("Task added:", result);
            
            if (result.success) {
                input.value = "";
                alert("Task added successfully!");
                // Перезагрузим страницу чтобы увидеть задачу
                location.reload();
            } else if (result.error) {
                errorDiv.textContent = result.error;
                alert("Error: " + result.error);
            }
        } catch (jsonError) {
            console.error("JSON parse error:", jsonError);
            console.error("Response was:", text);
            errorDiv.textContent = "Server returned invalid JSON";
            alert("Server error - check console for details");
        }
        
    } catch (error) {
        console.error("Network error:", error);
        errorDiv.textContent = "Network error: " + error.message;
        alert("Network error - check console");
    }
});