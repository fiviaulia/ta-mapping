import { useEffect, useState } from 'react';
import { Page } from '$app/components/Breadcrumbs';
import { Default } from '$app/components/layouts/Default';
import { useTranslation } from 'react-i18next';
import { MapContainer, TileLayer, Marker, Popup, Rectangle, useMap } from 'react-leaflet';
import 'leaflet/dist/leaflet.css';

interface Area {
  name: string;
  bounds: [[number, number], [number, number]];
}

interface Client {
  id: number;
  name: string;
  status?: string;
  position: [number, number];
}

const areas: Area[] = [
  {
    name: 'Area Jakarta',
    bounds: [[-6.25, 106.75], [-6.15, 106.85]],
  },
  {
    name: 'Area Bandung',
    bounds: [[-6.95, 107.55], [-6.85, 107.65]],
  },
  {
    name: 'Area Surabaya',
    bounds: [[-7.3, 112.7], [-7.2, 112.8]],
  },
];

const initialClients: Client[] = [
  { id: 1, name: 'Client A', position: [-6.2, 106.8] },
  { id: 2, name: 'Fivi', status: 'Aktif', position: [-6.91, 107.61] },
  { id: 3, name: 'Client C', position: [-7.25, 112.75] },
  { id: 4, name: 'Client D', position: [-6.23, 106.77] },
];

function MapFocus({ bounds }: { bounds: Area['bounds'] }) {
  const map = useMap();
  useEffect(() => {
    map.fitBounds(bounds);
  }, [bounds, map]);

  return null;
}

function isClientInArea(clientPos: [number, number], bounds: Area['bounds']) {
  const [southWest, northEast] = bounds;
  const [lat, lng] = clientPos;
  return lat >= southWest[0] && lat <= northEast[0] && lng >= southWest[1] && lng <= northEast[1];
}

export default function MapViewer() {
  const [t] = useTranslation();
  const pages: Page[] = [{ name: t('Mapping'), href: '/map' }];
  const [selectedArea, setSelectedArea] = useState<Area>(areas[0]);
  const [clientList, setClientList] = useState<Client[]>(initialClients);
  const [menuOpenId, setMenuOpenId] = useState<number | null>(null);

  const filteredClients = clientList.filter(client =>
    isClientInArea(client.position, selectedArea.bounds)
  );

  const handleEditClient = (id: number) => {
    console.log(`Edit client id ${id}`);
    alert('Edit client (fitur belum aktif)');
    setMenuOpenId(null);
  };

  const handleDeleteClient = (id: number) => {
    setClientList(prev => prev.filter(client => client.id !== id));
    setMenuOpenId(null);
  };

  return (
    <Default title={t('Mapping')} breadcrumbs={pages}>
      {/* Filter Area */}
      <div className="flex flex-col gap-4 mb-4 md:flex-row md:items-center md:justify-between">
        <select
          value={selectedArea.name}
          onChange={(e) => {
            const area = areas.find((a) => a.name === e.target.value);
            if (area) setSelectedArea(area);
          }}
          className="border px-4 py-2 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 w-full md:w-[250px]"
        >
          {areas.map((area) => (
            <option key={area.name} value={area.name}>
              {area.name}
            </option>
          ))}
        </select>

        {/* Tombol Aksi */}
        <div className="flex gap-2">
          <button className="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition" onClick={() => alert('Add Client')}>
            ➕ Add Client
          </button>
          <button className="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition" onClick={() => alert('Add ODP')}>
            📍 Add ODP
          </button>
        </div>
      </div>

      {/* Map */}
      <div className="h-[600px] rounded-lg overflow-hidden shadow border">
        <MapContainer center={[-6.2, 106.816666]} zoom={13} scrollWheelZoom={true} style={{ height: '100%', width: '100%' }}>
          <TileLayer url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png" attribution="&copy; OpenStreetMap contributors" />
          <MapFocus bounds={selectedArea.bounds} />
          <Rectangle bounds={selectedArea.bounds} pathOptions={{ color: 'blue' }} />

          {/* Marker */}
          {filteredClients.map(client => (
            <Marker key={client.id} position={client.position}>
              <Popup>
                <div className="relative">
                  <div className="flex justify-between items-start">
                    <div>
                      <div className="font-semibold">{client.name}</div>
                      {client.status && <div className="text-sm text-green-600">Status: {client.status}</div>}
                    </div>
                    <div className="relative">
                      <button onClick={() => setMenuOpenId(client.id)} className="text-gray-500 hover:text-black ml-2 text-xl">⋮</button>
                      {menuOpenId === client.id && (
                        <div className="absolute right-0 mt-2 w-24 bg-white border rounded shadow z-10">
                          <button
                            onClick={() => handleEditClient(client.id)}
                            className="block w-full text-left px-3 py-1 hover:bg-gray-100"
                          >
                            Edit
                          </button>
                          <button
                            onClick={() => handleDeleteClient(client.id)}
                            className="block w-full text-left px-3 py-1 hover:bg-gray-100 text-red-600"
                          >
                            Hapus
                          </button>
                        </div>
                      )}
                    </div>
                  </div>
                </div>
              </Popup>
            </Marker>
          ))}
        </MapContainer>
      </div>
    </Default>
  );
}
