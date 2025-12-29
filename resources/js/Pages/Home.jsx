import { Head } from '@inertiajs/react'

export default function Home({dados}) {
  return (
    <>
      <Head title={dados.tittle} />
      <div>
        <h1>{dados.tittle} Inertia + React funcionando 🚀</h1>
      </div>
    </>
  )
}