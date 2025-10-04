import reactLogo from "@images/react.svg";
import viteLogo from "../public/vite.svg";
import getData from "../services/api";
import "./App.css";

function App() {
    const get = async () => {
        const res = await getData();
        console.log(res);
    };

    return (
        <>
            <div>
                <a href="https://vite.dev" target="_blank">
                    <img src={viteLogo} className="logo" alt="Vite logo" />
                </a>
                <a href="https://react.dev" target="_blank">
                    <img
                        src={reactLogo}
                        className="logo react"
                        alt="React logo"
                    />
                </a>
            </div>
            <h1>Vite + React</h1>
            <div className="card">
                <button onClick={get}>get data</button>
            </div>
        </>
    );
}

export default App;
