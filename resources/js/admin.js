import React from "react";
import ReactDOM from "react-dom/client";
import * as DropdownMenu from "@radix-ui/react-dropdown-menu";

// Mount dropdown to each post row
document.querySelectorAll("[id^='dropdown-']").forEach(el => {
    const root = ReactDOM.createRoot(el);
    root.render(
        <DropdownMenu.Root>
            <DropdownMenu.Trigger className="px-2 py-1 bg-gray-200 rounded">
                Actions
            </DropdownMenu.Trigger>
            <DropdownMenu.Content className="bg-white shadow rounded p-2">
                <DropdownMenu.Item>Edit</DropdownMenu.Item>
                <DropdownMenu.Item className="text-red-600">Delete</DropdownMenu.Item>
            </DropdownMenu.Content>
        </DropdownMenu.Root>
    );
});
