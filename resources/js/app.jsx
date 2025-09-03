import React from "react";
import ReactDOM from "react-dom/client";
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


// Demo components using Radix UI (make sure you created these)
import TabsDemo from "./components/TabsDemo";
import DropdownDemo from "./components/DropdownDemo";
import ModalDemo from "./components/ModalDemo";

function mount(id, el) {
  const node = document.getElementById(id);
  if (node && el) {
    ReactDOM.createRoot(node).render(el);
  }
}

// Admin page mount points
mount("admin-tabs", <TabsDemo />);
mount("admin-dropdown", <DropdownDemo />);
mount("admin-modal", <ModalDemo />);
