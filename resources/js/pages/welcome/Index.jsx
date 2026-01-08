import { useEffect, useState } from 'react';
import MainLayout from '@/Layouts/MainLayout';

export default function Index() {
    const [vehicules, setVehicules] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    useEffect(() => {
        fetch('/api/vehicules')
            .then(res => res.ok ? res.json() : Promise.reject('Erreur lors du chargement des véhicules'))
            .then(data => {
                setVehicules(data);
                setLoading(false);
            })
            .catch(err => {
                setError(err);
                setLoading(false);
            });
    }, []);

    return (
        <MainLayout title="Véhicules">
            {loading && <p className="text-gray-500">Chargement...</p>}
            {error && <p className="text-red-500 font-semibold">{error}</p>}
            {!loading && !error && (
                <div className="overflow-x-auto">
                    <table className="min-w-full bg-white shadow rounded-lg">
                        <thead className="bg-gray-200">
                            <tr>
                                <th className="px-4 py-2 text-left">ID</th>
                                <th className="px-4 py-2 text-left">Marque</th>
                                <th className="px-4 py-2 text-left">Modèle</th>
                                <th className="px-4 py-2 text-left">Immatriculation</th>
                                <th className="px-4 py-2 text-left">Places</th>
                                <th className="px-4 py-2 text-left">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            {vehicules.length === 0 && (
                                <tr>
                                    <td colSpan="6" className="px-4 py-4 text-center text-gray-500">Aucun véhicule trouvé</td>
                                </tr>
                            )}
                            {vehicules.map(v => (
                                <tr key={v.id} className="border-t">
                                    <td className="px-4 py-2">{v.id}</td>
                                    <td className="px-4 py-2">{v.marque}</td>
                                    <td className="px-4 py-2">{v.modele}</td>
                                    <td className="px-4 py-2">{v.immatriculation}</td>
                                    <td className="px-4 py-2">{v.nombre_places}</td>
                                    <td className="px-4 py-2">
                                        <span className={`px-2 py-1 rounded text-white text-sm
                                            ${v.statut === 'disponible' ? 'bg-green-500' :
                                            v.statut === 'maintenance' ? 'bg-yellow-500' :
                                            'bg-red-500'}`}>
                                            {v.statut}
                                        </span>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            )}
        </MainLayout>
    );
}
