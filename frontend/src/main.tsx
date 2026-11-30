import React from 'react';
import { createRoot } from 'react-dom/client';

function App() {
  return (
    <main style={{ fontFamily: 'system-ui', maxWidth: 760, margin: '4rem auto', padding: '0 1rem' }}>
      <h1>Magento AI Assistant</h1>
      <p>Interface React inicial. Na etapa de frontend vamos implementar o chat e a comunicação com o AI Agent Host.</p>
      <p><strong>Status:</strong> scaffold criado.</p>
    </main>
  );
}

createRoot(document.getElementById('root')!).render(
  <React.StrictMode><App /></React.StrictMode>
);
