import * as Dialog from '@radix-ui/react-dialog';

export default function ModalDemo() {
  return (
    <Dialog.Root>
      <Dialog.Trigger className="px-3 py-1 rounded bg-gray-100">Open Modal</Dialog.Trigger>
      <Dialog.Portal>
        <Dialog.Overlay className="fixed inset-0 bg-black/50" />
        <Dialog.Content className="fixed left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 bg-white p-6 rounded-xl w-[90vw] max-w-md shadow">
          <Dialog.Title className="text-lg font-bold mb-2">Admin Modal</Dialog.Title>
          <Dialog.Description className="text-sm mb-4">Use this as a demo modal.</Dialog.Description>
          <div className="text-right">
            <Dialog.Close className="px-3 py-1 rounded bg-gray-800 text-white">Close</Dialog.Close>
          </div>
        </Dialog.Content>
      </Dialog.Portal>
    </Dialog.Root>
  );
}
