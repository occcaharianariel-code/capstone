import React from 'react';
import { Button, Table } from 'antd';

export default function Dashboard() {
    const dataSource = [
        { key: 1, name: 'John', age: 25 },
        { key: 2, name: 'Jane', age: 30 },
    ];

    const columns = [
        { title: 'Name', dataIndex: 'name' },
        { title: 'Age', dataIndex: 'age' },
    ];

    return (
        <div style={{ padding: 20 }}>
            <h1>Dashboard</h1>

            <Button type="primary">Click Me</Button>

            <Table
                dataSource={dataSource}
                columns={columns}
                style={{ marginTop: 20 }}
            />
        </div>
    );
}