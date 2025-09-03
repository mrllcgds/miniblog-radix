import * as Tabs from '@radix-ui/react-tabs';

export default function TabsDemo() {
  return (
    <Tabs.Root defaultValue="tab1">
      <Tabs.List className="flex gap-2 mb-3">
        <Tabs.Trigger className="px-3 py-1 rounded bg-gray-100" value="tab1">Overview</Tabs.Trigger>
        <Tabs.Trigger className="px-3 py-1 rounded bg-gray-100" value="tab2">Settings</Tabs.Trigger>
      </Tabs.List>
      <Tabs.Content value="tab1">This is the Overview tab.</Tabs.Content>
      <Tabs.Content value="tab2">This is the Settings tab.</Tabs.Content>
    </Tabs.Root>
  );
}
