import React from "react";
import Layout from "../../Components/Layout";
import { Link} from "@inertiajs/react";

export default function Index({ products }) {
  const destroy = (id) => {
    if (confirm("Are you sure?")) {
      Inertia.delete(`/products/${id}`);
    }
  };

  return (
    <Layout>
      <h1>Products</h1>
      <table border="1" cellPadding="5">
        <thead>
          <tr>
            <th>Name</th><th>Description</th><th>Price</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
          {products.map(p => (
            <tr key={p.id}>
              <td>{p.name}</td>
              <td>{p.description}</td>
              <td>${p.price}</td>
              <td>
                <Link href={`/products/${p.id}/edit`}>Edit</Link> | 
                <button onClick={() => destroy(p.id)}>Delete</button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </Layout>
  );
}