import * as DropdownMenu from '@radix-ui/react-dropdown-menu';

export default function DropdownDemo() {
  return (
    <DropdownMenu.Root>
      <DropdownMenu.Trigger className="px-3 py-1 rounded bg-gray-100">Open Menu</DropdownMenu.Trigger>
      <DropdownMenu.Content className="rounded shadow bg-white p-2">
        <DropdownMenu.Item className="px-3 py-1 rounded hover:bg-gray-100">Action 1</DropdownMenu.Item>
        <DropdownMenu.Item className="px-3 py-1 rounded hover:bg-gray-100">Action 2</DropdownMenu.Item>
      </DropdownMenu.Content>
    </DropdownMenu.Root>
  );
}
